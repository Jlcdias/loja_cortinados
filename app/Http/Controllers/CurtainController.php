<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCurtainRequest;
use App\Http\Requests\UpdateCurtainRequest;
use App\Models\Collection;
use App\Models\Curtain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CurtainController extends Controller
{
    /**
     * Lista todos os cortinados e artigos (chama indexByCollection com $id = 0).
     */
    public function index(Request $request)
    {
        return $this->indexByCollection($request, 0);
    }

    /**
     * Lista cortinados filtrados por coleção, pesquisa por texto, ordenação e paginação.
     * Inclui também um artigo em destaque aleatório a cada carregamento da página.
     */
    public function indexByCollection(Request $request, $id)
    {
        $colecoes = Collection::orderBy('name', 'asc')->get();
        $idColecaoAtiva = (int) $id;

        if ($idColecaoAtiva === 0) {
            $query = Curtain::with('collection');
            $colecaoAtual = null;
        } else {
            $colecaoAtual = Collection::findOrFail($idColecaoAtiva);
            $query = $colecaoAtual->curtains()->with('collection');
        }

        // Pesquisa por nome, tecido, cor ou descrição
        $pesquisa = trim((string) $request->input('pesquisa', ''));
        if ($pesquisa !== '') {
            $query->where(function ($q) use ($pesquisa) {
                $q->where('name', 'like', "%{$pesquisa}%")
                    ->orWhere('fabric', 'like', "%{$pesquisa}%")
                    ->orWhere('color', 'like', "%{$pesquisa}%")
                    ->orWhere('description', 'like', "%{$pesquisa}%");
            });
        }

        // Ordenação ascendente / descendente
        $ordenar = $request->input('ordenar', 'recent');
        switch ($ordenar) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            default:
                $ordenar = 'recent';
                $query->orderBy('created_at', 'desc');
                break;
        }

        // Paginação mantendo os filtros na URL
        $cortinados = $query->paginate(6)->withQueryString();

        // Destaque aleatório diferente a cada refresh
        $destaque = Curtain::with('collection')->inRandomOrder()->first();

        return view('curtains.index', [
            'cortinados' => $cortinados,
            'colecoes' => $colecoes,
            'idColecaoAtiva' => $idColecaoAtiva,
            'colecaoAtual' => $colecaoAtual,
            'pesquisa' => $pesquisa,
            'ordenar' => $ordenar,
            'destaque' => $destaque,
        ]);
    }

    /**
     * Página pública de detalhes de um cortinado/artigo.
     */
    public function show($id)
    {
        $cortinado = Curtain::with('collection')->findOrFail($id);
        $colecao = $cortinado->collection;

        // Destaque aleatório (tenta escolher outro artigo diferente do atual)
        $destaque = Curtain::with('collection')
            ->where('id', '!=', $cortinado->id)
            ->inRandomOrder()
            ->first() ?? $cortinado;

        return view('curtains.show', [
            'cortinado' => $cortinado,
            'colecao' => $colecao,
            'destaque' => $destaque,
        ]);
    }

    /**
     * Formulário de criação de cortinado (apenas administrador).
     */
    public function create()
    {
        if (! Auth::user()->isAdmin) {
            return redirect()->route('curtains.index')
                ->with('error', 'Acesso restrito a administradores.');
        }

        $colecoes = Collection::orderBy('name', 'asc')->get();

        return view('curtains.create', [
            'colecoes' => $colecoes,
        ]);
    }

    /**
     * Guarda um novo cortinado na base de dados (apenas administrador).
     */
    public function store(StoreCurtainRequest $request)
    {
        $imgUrl = $request->input('img');

        if ($request->hasFile('img_file')) {
            $image = $request->file('img_file');
            $iname = 'cortinado_' . time();
            $folder = 'img/cortinados';
            $fileName = $iname . '.' . $image->getClientOriginalExtension();
            $image->storeAs($folder, $fileName, 'public');
            $imgUrl = '/storage/' . $folder . '/' . $fileName;
        }

        $cortinado = new Curtain();
        $cortinado->name = $request->name;
        $cortinado->description = $request->description;
        $cortinado->fabric = $request->fabric;
        $cortinado->dimensions = $request->dimensions;
        $cortinado->color = $request->color;
        $cortinado->img = $imgUrl;
        $cortinado->price = $request->price;
        $cortinado->collection_id = $request->collection_id;
        $cortinado->owner_id = Auth::user()->id;
        $cortinado->save();

        return redirect()->route('curtains.show', $cortinado->id)
            ->with('success', 'Artigo criado com sucesso!');
    }

    /**
     * Formulário de edição de cortinado (reutiliza curtains.create, apenas administrador).
     */
    public function edit($id)
    {
        if (! Auth::user()->isAdmin) {
            return redirect()->route('curtains.index')
                ->with('error', 'Acesso restrito a administradores.');
        }

        $cortinado = Curtain::findOrFail($id);
        $colecoes = Collection::orderBy('name', 'asc')->get();

        return view('curtains.create', [
            'colecoes' => $colecoes,
            'cortinado' => $cortinado,
        ]);
    }

    /**
     * Atualiza os dados de um cortinado existente (apenas administrador).
     */
    public function update(UpdateCurtainRequest $request, $id)
    {
        $cortinado = Curtain::findOrFail($id);

        $imgUrl = $cortinado->img;

        if ($request->hasFile('img_file')) {
            $image = $request->file('img_file');
            $iname = 'cortinado_' . time();
            $folder = 'img/cortinados';
            $fileName = $iname . '.' . $image->getClientOriginalExtension();
            $image->storeAs($folder, $fileName, 'public');
            $imgUrl = '/storage/' . $folder . '/' . $fileName;
        } elseif ($request->filled('img')) {
            $imgUrl = $request->input('img');
        }

        $cortinado->name = $request->name;
        $cortinado->description = $request->description;
        $cortinado->fabric = $request->fabric;
        $cortinado->dimensions = $request->dimensions;
        $cortinado->color = $request->color;
        $cortinado->img = $imgUrl;
        $cortinado->price = $request->price;
        $cortinado->collection_id = $request->collection_id;
        $cortinado->owner_id = Auth::user()->id;
        $cortinado->save();

        return redirect()->route('curtains.show', $cortinado->id)
            ->with('success', 'Artigo atualizado com sucesso!');
    }

    /**
     * Elimina um cortinado da base de dados (apenas administrador).
     */
    public function destroy($id)
    {
        if (! Auth::user()->isAdmin) {
            return redirect()->route('curtains.index')
                ->with('error', 'Acesso restrito a administradores.');
        }

        $cortinado = Curtain::findOrFail($id);
        $cortinado->delete();

        return redirect()->route('curtains.index')
            ->with('success', 'Artigo eliminado com sucesso!');
    }
}
