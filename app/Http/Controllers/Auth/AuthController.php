<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * Mostrar formulario de login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Procesar login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        // Verificar si el usuario existe
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Las credenciales no coinciden con nuestros registros.');
        }

        // Verificar si el usuario está activo
        if (!$user->activo) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Tu cuenta está inactiva. Contacta al administrador.');
        }

        // Intentar autenticación
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Registrar último acceso
            $user->update(['last_login' => now()]);

            return redirect()->intended('dashboard')
                ->with('success', '¡Bienvenido ' . $user->nombre . '!');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Las credenciales no coinciden con nuestros registros.');
    }

    /**
     * Mostrar formulario de registro (SOLO PARA CONTRATISTAS)
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Procesar registro de contratista
     */
    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|max:120|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'terminos' => 'required|accepted',
        ], [
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'terminos.accepted' => 'Debes aceptar los términos y condiciones.',
        ]);

        try {
            DB::beginTransaction();

            // Crear usuario
            $user = User::create([
                'nombre' => $request->nombre,
                'apellido' => $request->apellido,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'activo' => true, // Auto-activado para contratistas
            ]);

            // Asignar rol de contratista
            $user->assignRole('contratista');

            DB::commit();

            // Autenticar automáticamente
            Auth::login($user);

            return redirect()->route('dashboard')
                ->with('success', '¡Registro exitoso! Bienvenido al sistema.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Error al registrar usuario: ' . $e->getMessage());
        }
    }

    /**
     * Cerrar sesión
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Sesión cerrada exitosamente.');
    }

    /**
     * Mostrar formulario de recuperación de contraseña
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Enviar email de recuperación de contraseña
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'No encontramos un usuario con ese correo electrónico.',
        ]);

        // Aquí implementarías el envío de email con el token
        // Por ahora solo retornamos un mensaje
        
        return back()
            ->with('success', 'Te hemos enviado un enlace para restablecer tu contraseña.');
    }

    /**
     * Mostrar formulario para cambiar contraseña
     */
    public function showResetPasswordForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    /**
     * Cambiar contraseña
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Aquí implementarías la lógica de verificación del token
        // Por ahora solo actualizamos la contraseña directamente

        try {
            $user = User::where('email', $request->email)->firstOrFail();
            
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            return redirect()->route('login')
                ->with('success', 'Contraseña restablecida exitosamente.');

        } catch (\Exception $e) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Error al restablecer la contraseña.');
        }
    }
}