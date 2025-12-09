<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Rules\StrongPassword;
use App\Http\Controllers\CartController;
use Illuminate\Support\Str;
class ClientAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            $client = Auth::user();

            // Condition explicite de 2FA
            if ($client->two_factor_secret !== null && $client->two_factor_secret !== '') {
                $code = random_int(100000, 999999);

                // Déconnecte et prépare la vérification
                Auth::logout();

                return redirect()->route('login')
                    ->with([
                        'two_factor_challenge' => true,
                        'two_factor_code' => $code,
                        'two_factor_email' => $client->email
                    ]);
            }

            // Transfert du panier session vers la base de données
            app(CartController::class)->transferSessionCartToDatabase();

            return redirect()->intended('/compte');
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ]);
    }
    // Nouvelle méthode pour vérifier le code 2FA
    public function verifyTwoFactor(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        // Récupère le code de session
        $expectedCode = $request->session()->get('two_factor_code');
        $email = $request->session()->get('two_factor_email');

        if ($request->code == $expectedCode) {
            // Reconnecte l'utilisateur
            $client = Client::where('email', $email)->first();
            Auth::login($client);

            // Nettoie la session
            $request->session()->forget(['two_factor_code', 'two_factor_email']);

            return redirect()->intended('/compte');
        }

        return back()->withErrors([
            'code' => 'Le code de vérification est incorrect.',
        ]);
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:clients'],
            'password' => ['required', 'string', new StrongPassword, 'confirmed'],
        ]);

        $client = Client::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($client);
        return redirect('/compte');
    }

    // Méthode pour activer le 2FA
    public function enableTwoFactor(Request $request)
{
    $client = Auth::user();

    // Génère un code secret
    $secret = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

    // Mise à jour directe
    Client::where('id', $client->id)
        ->update(['two_factor_secret' => $secret]);

    return redirect('/compte')->with('status', 'Authentification à deux facteurs activée');
}

public function disableTwoFactor()
{
    $client = Auth::user();

    // Mise à jour directe
    Client::where('id', $client->id)
        ->update(['two_factor_secret' => null]);

    return redirect('/compte')->with('status', 'Authentification à deux facteurs désactivée');
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function showForgotPasswordForm()
{
    return view('auth.forgot-password');
}

public function resetPassword(Request $request)
{
    $request->validate([
        'email' => 'required|email',
    ]);

    $client = Client::where('email', $request->email)->first();

    if (!$client) {
        return back()->withErrors([
            'email' => 'Aucun compte trouvé avec cette adresse email.',
        ]);
    }

    // Générer un mot de passe temporaire
    $tempPassword = Str::random(12);

    $client->password = Hash::make($tempPassword);
    $client->save();

    // Retourner le mot de passe temporaire dans la session
    return back()->with([
        'temp_password' => $tempPassword,
        'status' => 'Votre mot de passe a été réinitialisé.'
    ]);
}
}
