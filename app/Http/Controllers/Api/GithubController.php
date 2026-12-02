<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GithubController extends Controller
{
    /**
     * Redirige al usuario a GitHub.
     */
    public function redirect()
    {
        $url = "https://github.com/login/oauth/authorize?" .
            http_build_query([
                'client_id' => env('GITHUB_CLIENT_ID'),
                'redirect_uri' => env('GITHUB_REDIRECT_URI'),
                'scope' => 'read:user user:email'
            ]);

        return redirect($url);
    }

    /**
     * Conecta la cuenta de GitHub con el usuario autenticado.
     */
    public function connect(Request $request)
    {
        $request->validate([
            'code' => 'required|string'
        ]);

        // Usuario autenticado mediante Bearer Token
        $user = $request->user();

        /**
         * 1. Intercambiar el code por un access token
         */
        $response = Http::asForm()->post(
            'https://github.com/login/oauth/access_token',
            [
                'client_id' => env('GITHUB_CLIENT_ID'),
                'client_secret' => env('GITHUB_CLIENT_SECRET'),
                'code' => $request->code,
            ]
        );

        parse_str($response->body(), $data);

        if (!isset($data['access_token'])) {

            return response()->json([
                'message' => 'No se pudo obtener el access token.',
                'github_response' => $data
            ], 400);

        }

        $token = $data['access_token'];

        /**
         * 2. Obtener información del usuario de GitHub
         */
        $githubUser = Http::withToken($token)
            ->get('https://api.github.com/user')
            ->json();

        /**
         * 3. Guardar datos en la base de datos
         */
        $user->update([

            'github_id' => $githubUser['id'],

            'github_username' => $githubUser['login'],

            'github_avatar' => $githubUser['avatar_url'],

            'github_token' => $token,

            'github_connected_at' => now()

        ]);

        /**
         * 4. Responder al frontend
         */
        return response()->json([

            'message' => 'Cuenta de GitHub vinculada correctamente.',

            'github' => [

                'id' => $githubUser['id'],

                'username' => $githubUser['login'],

                'name' => $githubUser['name'],

                'avatar' => $githubUser['avatar_url'],

                'public_repos' => $githubUser['public_repos'],

                'followers' => $githubUser['followers'],

                'following' => $githubUser['following']

            ]

        ]);
    }
}