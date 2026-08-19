<?php

namespace App\Http\Controllers\Api\V1\Auth;

use Throwable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\Avatar;
use App\Models\Game;
use App\Services\Auth\OtpService;
use App\Services\Auth\GoogleAuthService;
use App\Services\UploadService;
use App\Services\DeviceService;
use App\Models\User;
use App\Models\UserTravelFeedback;
use App\Services\GameHelperService;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    /**
     * LOGIN (COOKIE BASED AUTH)
     */
    public function login(
        LoginRequest $request,
        OtpService $otpService,
        UploadService $uploadService,
        DeviceService $deviceService
    ) {
        DB::beginTransaction();

        try {

            $result = match ($request->type) {

                'guest' => $this->guestLogin($request, $uploadService),

                'google' => $this->googleLogin($request),

                'otp' => $this->otpLogin($request, $otpService),

                default => throw new \Exception('Invalid login type')
            };

            // OTP step 1 (send only)
            if (isset($result['otp_sent'])) {
                DB::commit();

                return ApiResponse::success('OTP sent successfully');
            }

            if (!empty($result['error'])) {

                DB::rollBack();

                return ApiResponse::error(
                    $result['message']
                );
            }

            $user = $result['user'];
            $reloadLeaderboard = $result['reload_leaderboard'] ?? false;

            // device tracking
            $deviceService->track($user, $request);

            // $token = $user->createToken('access-token')->plainTextToken;
            // cookie-based login
            // auth()->login($user, true);

            // auth()->login($user, true);

            // request()->session()->regenerate();
            $user->tokens()->delete();
            DB::commit();
            $token = $user->createToken('access-token')->plainTextToken;
            // $cookieMinutes = $user->type === 'guest'
            //     ? (60 * 24)      // 1 day
            //     : (60 * 24 * 7); // 7 days
            // $cookie = cookie(
            //     'access_token',
            //     $token,
            //     $cookieMinutes,
            //     '/',
            //     null, //.runtime-solutions.net
            //     false, //app()->environment('production'),
            //     true,
            //     false,
            //     'Lax'
            // );

            // return ApiResponse::success(
            //     $result['message'] ?? 'Login successful',
            //     [
            //         'user' => new UserResource($user),
            //         'is_new_user' => $result['is_new_user'] ?? false,
            //         'game_mapped' => $result['game_mapped'] ?? false,
            //         'reload_leaderboard' => $result['reload_leaderboard'] ?? false,
            //     ]
            // )->withCookie($cookie);

            return ApiResponse::success(
                $result['message'] ?? 'Login successful',
                [
                    'user' => new UserResource($user),
                    'token' => $token,
                    'is_new_user' => $result['is_new_user'] ?? false,
                    'game_mapped' => $result['game_mapped'] ?? false,
                    'reload_leaderboard' => $result['reload_leaderboard'] ?? false,
                ]
            );
            // return ApiResponse::success(
            //     'Login successful',
            //     new UserResource($user)
            // )->withCookie($cookie);
        } catch (Throwable $e) {

            DB::rollBack();
            report($e);

            return ApiResponse::serverError(
                app()->environment('local')
                    ? $e->getMessage()
                    : 'Server Error'
            );
        }
    }

    /**
     * CURRENT USER
     */
    public function me()
    {
        // return response()->json([
        //     'auth_check' => auth()->check(),
        //     'user' => auth()->user(),
        //     'session_id' => session()->getId(),
        // ]);
        return ApiResponse::success(
            'User fetched successfully',
            new UserResource(auth()->user())
        );
    }


    public function logout(Request $request)
    {
        $token = $request->bearerToken();

        $accessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($token);

        if ($accessToken) {

            $id = $accessToken->id;

            $accessToken->delete();

            return ApiResponse::success(
                'Logged out successfully'
            );
        }

        return response()->json([
            'message' => 'token not found'
        ]);
    }

    /**
     * GUEST LOGIN
     */
    private function guestLogin($request, $uploadService)
    {
        // dd($request->all());
        $image = null;

        // If image is numeric (avatar id)
        if (is_numeric($request->image)) {

            $avatar = Avatar::find($request->image);

            $image = $avatar?->image;
        }
        // If image file uploaded
        elseif ($request->hasFile('image')) {

            $image = $uploadService->uploadUserImage(
                $request->file('image')
            );
        }
        $user = User::create([
            'name' => $request->name,
            'gender' => $request->gender,
            'age' => $request->age,
            'image' => $image,
            'type' => 'guest',
            'is_guest' => 1,
            'is_active' => 1,
        ]);

        return ['user' => $user];
    }

    /**
     * GOOGLE LOGIN (WITH IMAGE DOWNLOAD)
     */
    // private function googleLogin($request)
    // {
    //     $googleService = app(GoogleAuthService::class);
    //     $googleUser = $googleService->verify(
    //         $request->access_token
    //     );

    //     $imagePath = null;

    //     if (!empty($googleUser['picture'])) {
    //         $imagePath = app(UploadService::class)
    //             ->uploadFromUrl($googleUser['picture'], 'uploads/users');
    //     }

    //     // download google profile image
    //     // if (!empty($googleUser['picture'])) {

    //     //     try {
    //     //         $imageContent = Http::get($googleUser['picture'])->body();

    //     //         $fileName = 'users/' . Str::uuid() . '.jpg';

    //     //         Storage::disk('public')->put($fileName, $imageContent);

    //     //         $imagePath = $fileName;
    //     //     } catch (\Throwable $e) {
    //     //         report($e);
    //     //         $imagePath = null;
    //     //     }
    //     // }

    //     // $user = User::updateOrCreate(
    //     //     ['email' => $googleUser['email']],
    //     //     [
    //     //         'name' => $googleUser['name'],
    //     //         'image' => $imagePath,
    //     //         'type' => 'google',
    //     //         'is_active' => 1,
    //     //     ]
    //     // );

    //     $user =  User::updateOrCreate(
    //         [
    //             'email' => $googleUser['email']
    //         ],
    //         [
    //             'google_access_token' => $googleUser['google_id'],
    //             'name' => $googleUser['name'],
    //             'image' => $imagePath,
    //             'type' => 'google',
    //             'is_active' => 1,
    //         ]
    //     );

    //     return ['user' => $user];
    // }

    // private function googleLogin($request)
    // {
    //     $googleService = app(GoogleAuthService::class);

    //     $googleUser = $googleService->verify(
    //         $request->access_token
    //     );

    //     $imagePath = null;

    //     if (!empty($googleUser['picture'])) {
    //         $imagePath = app(UploadService::class)
    //             ->uploadFromUrl($googleUser['picture'], 'uploads/users');
    //     }

    //     // Check if user already exists
    //     $existingUser = User::where('email', $googleUser['email'])->first();

    //     $isNewUser = !$existingUser;

    //     $user = User::updateOrCreate(
    //         [
    //             'email' => $googleUser['email']
    //         ],
    //         [
    //             'google_access_token' => $googleUser['google_id'],
    //             'name' => $googleUser['name'],
    //             'image' => $imagePath,
    //             'type' => 'google',
    //             'is_active' => 1,
    //         ]
    //     );


    //     if ($request->filled('guest_id') && $request->filled('game_id')) {

    //         $guestUser = User::where('id', $request->guest_id)
    //             ->where('is_guest', 1)
    //             ->first();

    //         if ($guestUser) {

    //             $guestGame = Game::where('id', $request->game_id)
    //                 ->where('user_id', $guestUser->id)
    //                 ->first();

    //             if ($guestGame) {

    //                 // Has Google user already played today's game?
    //                 $alreadyPlayedToday = Game::where('user_id', $user->id)
    //                     ->whereDate('created_at', today())
    //                     ->exists();

    //                 if (!$alreadyPlayedToday) {

    //                     DB::transaction(function () use (
    //                         $guestGame,
    //                         $guestUser,
    //                         $user,
    //                         $isNewUser
    //                     ) {

    //                         // Move game ownership
    //                         $guestGame->update([
    //                             'user_id' => $user->id,
    //                         ]);

    //                         // Bonus for new user
    //                         if ($isNewUser) {

    //                             $bonusPoints = 25;

    //                             // $user->increment(
    //                             //     'total_score',
    //                             //     $bonusPoints
    //                             // );

    //                             $guestGame->update([
    //                                 // 'user_id' => $user->id,
    //                                 'bonus_score'   => $bonusPoints,
    //                             ]);
    //                         }
    //                     });
    //                 }
    //             }
    //         }
    //     }

    //     return [
    //         'user' => $user,
    //         'is_new_user' => $isNewUser
    //     ];
    // }

    private function googleLogin($request)
    {
        // $googleService = app(GoogleAuthService::class);

        // $googleUser = $googleService->verify(
        //     $request->access_token
        // );

        $imagePath = null;

        if (!empty($request->picture)) {

            try {

                $imagePath = app(UploadService::class)
                    ->uploadFromUrl(
                        $request->picture,
                        'uploads/users'
                    );
            } catch (\Throwable $e) {

                report($e);
            }
        }

        $existingUser = User::where(
            'email',
            $request->email
        )->first();

        $isNewUser = !$existingUser;

        $user = User::updateOrCreate(
            [
                'email' => $request->email
            ],
            [
                'google_access_token' => $request->google_id,
                'name' => $request->name,
                'image' => $imagePath ?: ($existingUser?->image),
                'type' => 'google',
                'is_active' => 1,
                'is_guest' => 0,
            ]
        );

        $response = [
            'user' => $user,
            'is_new_user' => $isNewUser,
            'game_mapped' => false,
            'reload_leaderboard' => false,
            'message' => 'Login successful',
        ];


        if ($request->filled('guest_id')) {

            $guestUser = User::where('id', $request->guest_id)
                ->where('is_guest', 1)
                ->first();

            if ($guestUser) {

                $guestGame = Game::where(
                    'user_id',
                    $guestUser->id
                )
                    ->latest('id')
                    ->first();

                // if ($guestGame) {


                //     if (!$isNewUser) {

                //         $alreadyPlayedToday = Game::where(
                //             'user_id',
                //             $user->id
                //         )
                //             ->where('status', 'completed')
                //             ->whereDate('created_at', today())
                //             ->exists();

                //         // dd($user->id, $alreadyPlayedToday);

                //         // if ($alreadyPlayedToday) {

                //         //     $response['message'] =
                //         //         'You have already played today. This guest game was not added to your account.';

                //         //     return $response;
                //         // }
                //         if ($alreadyPlayedToday) {
                //             $response['game_mapped'] = false;
                //             $response['reload_leaderboard'] = false;
                //             $response['message'] =
                //                 'You have already played today. This guest game was not added to your account.';

                //             return $response;
                //         }
                //     }

                //     DB::transaction(function () use (
                //         $guestGame,
                //         $user,
                //         $isNewUser
                //     ) {

                //         $guestUserId = $guestGame->user_id;

                //         $guestGame->update([
                //             'user_id'   => $user->id,
                //             'user_type' => 'google',
                //         ]);

                //         dd("user_id", $user->id);
                //         dd("guestUserId", $guestUserId);

                //         UserTravelFeedback::where('user_id', $guestUserId)
                //             ->update([
                //                 'user_id' => $user->id,
                //             ]);

                //         // UserTravelFeedback::where('game_id', $guestGame->id)
                //         //     ->update([
                //         //         'user_id' => $user->id,
                //         //     ]);

                //         if ($isNewUser) {

                //             $bonus = 20;

                //             $guestGame->update([
                //                 'bonus_score' => ($guestGame->bonus_score ?? 0) + $bonus,
                //                 'final_score' => ($guestGame->final_score ?? $guestGame->score) + $bonus,
                //             ]);
                //         }


                //         app(GameHelperService::class)
                //             ->rebuildUserStats($user->id);
                //     });

                //     $response['game_mapped'] = true;
                //     $response['reload_leaderboard'] = true;
                //     $response['message'] =
                //         'Game successfully added to your account.';
                // }

                if ($guestGame) {

                    $canMapGame = true;

                    if (!$isNewUser) {

                        $alreadyPlayedToday = Game::where('user_id', $user->id)
                            ->whereDate('created_at', today())
                            ->exists();

                        if ($alreadyPlayedToday) {
                            $canMapGame = false;

                            $response['game_mapped'] = false;
                            $response['reload_leaderboard'] = false;
                            $response['message'] =
                                'You have already played today. This guest game was not added to your account.';
                        }
                    }

                    // if ($canMapGame) {

                    //     DB::transaction(function () use (
                    //         $guestGame,
                    //         $user,
                    //         $isNewUser
                    //     ) {



                    //         $guestUserId = $guestGame->user_id;
                    //         // echo "<pre>";
                    //         // print_r("guestUserId". $guestUserId);
                    //         // print_r("user_id" . $user->id);
                    //         // print_r("guestGame" . $guestGame);
                    //         // echo "</pre>";
                    //         // die();

                    //         // $guestGame->update([
                    //         //     'user_id'   => $user->id,
                    //         //     'user_type' => 'google',
                    //         // ]);

                    //         $existingGame = Game::where('user_id', $user->id)
                    //             ->where('game_date', today()->toDateString())
                    //             ->first();

                    //         if (!$existingGame) {
                    //             $guestGame->update([
                    //                 'user_id'   => $user->id,
                    //                 'user_type' => 'google',
                    //             ]);
                    //         }

                    //         UserTravelFeedback::where('user_id', $guestUserId)
                    //             ->update([
                    //                 'user_id' => $user->id,
                    //             ]);

                    //         if ($isNewUser) {

                    //             $bonus = 20;

                    //             $guestGame->update([
                    //                 'bonus_score' => ($guestGame->bonus_score ?? 0) + $bonus,
                    //                 'final_score' => ($guestGame->final_score ?? $guestGame->score) + $bonus,
                    //             ]);
                    //         }

                    //         app(GameHelperService::class)
                    //             ->rebuildUserStats($user->id);
                    //     });

                    //     $response['game_mapped'] = true;
                    //     $response['reload_leaderboard'] = true;
                    //     $response['message'] =
                    //         'Game successfully added to your account.';
                    // }
                    if ($canMapGame) {
                        try {

                            DB::transaction(function () use (
                                $guestGame,
                                $user,
                                $isNewUser
                            ) {

                                $guestUserId = $guestGame->user_id;

                                $guestGame->update([
                                    'user_id'   => $user->id,
                                    'user_type' => 'google',
                                ]);

                                UserTravelFeedback::where('user_id', $guestUserId)
                                    ->update([
                                        'user_id' => $user->id,
                                    ]);

                                if ($isNewUser) {
                                    $bonus = 20;

                                    $guestGame->update([
                                        'bonus_score' => ($guestGame->bonus_score ?? 0) + $bonus,
                                        'final_score' => ($guestGame->final_score ?? $guestGame->score) + $bonus,
                                    ]);
                                }

                                app(GameHelperService::class)
                                    ->rebuildUserStats($user->id);
                            });

                            $response['game_mapped'] = true;
                            $response['reload_leaderboard'] = true;
                            $response['message'] = 'Game successfully added to your account.';
                        } catch (\Illuminate\Database\QueryException $e) {

                            if (($e->errorInfo[1] ?? null) == 1062) {

                                $response['game_mapped'] = false;
                                $response['reload_leaderboard'] = false;
                                $response['message'] =
                                    'You have already played today. This guest game was not added to your account.';
                            } else {
                                throw $e;
                            }
                        }
                    }
                }
            }
        }

        return $response;
    }

    /**
     * OTP LOGIN (STEP 1 + STEP 2)
     */
    private function otpLogin($request, $otpService)
    {
        // send OTP
        if (!$request->otp) {

            $otpService->send(
                $request->country_code,
                $request->mobile
            );

            return ['otp_sent' => true];
        }

        // verify OTP
        $user = $otpService->verifyAndLogin(
            $request->country_code,
            $request->mobile,
            $request->otp
        );

        return ['user' => $user];
    }
}
