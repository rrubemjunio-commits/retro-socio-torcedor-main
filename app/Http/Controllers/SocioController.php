<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\ReservaIngresso;
use App\Models\Socio;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SocioController extends Controller
{
    public function minhaConta(Request $request)
    {
        $usuario = $request->user()->load('reservasIngressos');

        return view('socios.minha-conta', compact('usuario'));
    }

    public function create()
    {
        return view('socios.create');
    }

    public function form()
    {
        return view('socios.form');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'cpf' => ['required', 'string', 'size:11', 'regex:/^[0-9]{11}$/', 'unique:users,cpf'],
            'telefone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'data_nascimento' => ['required', 'date'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nome.required' => 'Informe o nome completo.',
            'cpf.required' => 'Informe o CPF com 11 números, sem pontos ou traço.',
            'cpf.size' => 'O CPF deve ter exatamente 11 números, sem pontos ou traço.',
            'cpf.regex' => 'O CPF deve ter exatamente 11 números, sem pontos ou traço.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'telefone.required' => 'Informe o telefone.',
            'data_nascimento.required' => 'Informe a data de nascimento.',
            'password.required' => 'Informe uma senha.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirmação da senha não corresponde.',
        ]);

        $usuario = User::create([
            'name' => $dados['nome'],
            'email' => $dados['email'],
            'password' => $dados['password'],
            'cpf' => $dados['cpf'],
            'telefone' => $dados['telefone'],
            'data_nascimento' => $dados['data_nascimento'],
            'plano' => null,
            'ativo' => true,
            'papel' => 'admin',
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('socios.create')
            ->with('sucesso', 'Conta criada! Escolha um plano e aprove a assinatura para se tornar sócio.');
    }

    public function index()
    {
        $socios = Socio::whereNotNull('plano')->latest()->get();
        $sociosVaziosVisibilidade = $socios->isEmpty() ? '' : 'd-none';
        $usuarios = User::latest()->get();
        $usuariosVaziosVisibilidade = $usuarios->isEmpty() ? '' : 'd-none';
        $categorias = Categoria::withCount('produtos')->orderBy('nome')->get();
        $ingressos = ReservaIngresso::with('user')->latest()->get();

        $metricas = [
            'usuarios' => $usuarios->count(),
            'socios' => $socios->count(),
            'bronze' => $socios->where('plano', 'Bronze')->count(),
            'prata' => $socios->where('plano', 'Prata')->count(),
            'ouro' => $socios->where('plano', 'Ouro')->count(),
            'categorias' => $categorias->count(),
            'ingressos' => $ingressos->sum('quantidade'),
        ];

        return view('socios.index', compact(
            'socios',
            'sociosVaziosVisibilidade',
            'usuarios',
            'usuariosVaziosVisibilidade',
            'ingressos',
            'categorias',
            'metricas'
        ));
    }
}
