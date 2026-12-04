<?php

namespace App\Http\Controllers;

use App\Models\Curtain;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Lista "As Minhas Encomendas" do cliente autenticado (bloqueado para administradores).
     */
    public function index()
    {
        if (Auth::user()->isAdmin) {
            return redirect()->route('dashboard')
                ->with('error', 'Contas de administrador não efetuam compras.');
        }

        $user = Auth::user();
        $encomendas = $user->orders()
            ->with('curtain.collection')
            ->orderBy('date', 'desc')
            ->paginate(10);

        $totalGasto = $user->orders()
            ->with('curtain')
            ->get()
            ->sum(fn ($order) => $order->curtain ? $order->curtain->price : 0);

        return view('orders.index', [
            'encomendas' => $encomendas,
            'totalGasto' => $totalGasto,
        ]);
    }

    /**
     * Regista a compra de um cortinado/artigo pelo cliente autenticado.
     */
    public function store($c_id)
    {
        if (Auth::user()->isAdmin) {
            return back()->with('error', 'Os administradores não podem efetuar compras.');
        }

        $cortinado = Curtain::findOrFail($c_id);
        $cliente = Auth::user();

        $encomenda = new Order();
        $encomenda->client_id = $cliente->id;
        $encomenda->curtain_id = $cortinado->id;
        $encomenda->date = now();
        $encomenda->save();

        return redirect()->route('orders.index')
            ->with('success', 'Encomenda registada com sucesso para "' . $cortinado->name . '"!');
    }
}
