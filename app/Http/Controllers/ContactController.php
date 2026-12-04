<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageMail;
use App\Models\Curtain;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Mostra a página pública de contactos com informações da loja e formulário de email.
     */
    public function index()
    {
        $destaque = Curtain::with('collection')->inRandomOrder()->first();

        return view('contact.index', [
            'destaque' => $destaque,
        ]);
    }

    /**
     * Envia o email do formulário de contactos.
     */
    public function send(ContactRequest $request)
    {
        $dados = $request->validated();
        $destinatario = env('MAIL_CONTACT_TO', 'contacto@casacortina.pt');

        try {
            Mail::to($destinatario)->send(new ContactMessageMail($dados));
        } catch (\Throwable $e) {
            Log::warning('Envio de email de contacto registado em log: ' . $e->getMessage(), $dados);
        }

        return redirect()->route('contact.index')
            ->with('success', 'A sua mensagem foi enviada com sucesso! Entraremos em contacto brevemente.');
    }
}
