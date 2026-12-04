<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCollectionRequest;
use App\Http\Requests\UpdateCollectionRequest;
use App\Models\Collection;
use App\Models\Curtain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CollectionController extends Controller
{
    /**
     * Listagem pública de coleções com pesquisa, ordenação, paginação e destaque aleatório.
     */
    public function index(Request $request)
    {
        $query = Collection::withCount('curtains');

        $pesquisa = trim((string) $request->input('pesquisa', ''));
        if ($pesquisa !== '') {
            $query->where(function ($q) use ($pesquisa) {
                $q->where('name', 'like', "%{$pesquisa}%")
                    ->orWhere('description', 'like', "%{$pesquisa}%");
            });
        }

        $ordenar = $request->input('ordenar', 'name_asc');
        switch ($ordenar) {
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'count_desc':
                $query->orderBy('curtains_count', 'desc');
                break;
            default:
                $ordenar = 'name_asc';
                $query->orderBy('name', 'asc');
                break;
        }

        $colecoes = $query->paginate(6)->withQueryString();
        $destaque = Curtain::with('collection')->inRandomOrder()->first();

        return view('collections.index', [
            'colecoes' => $colecoes,
            'pesquisa' => $pesquisa,
            'ordenar' => $ordenar,
            'destaque' => $destaque,
        ]);
    }

    /**
     * Página pública de detalhes de uma coleção, com imagem grande e lista
     * de todos os cortinados/artigos pertencentes à coleção (relação 1 para muitos).
     */
    public function show($id)
    {
        $colecao = Collection::findOrFail($id);
        $cortinados = $colecao->curtains()->orderBy('price', 'asc')->paginate(6);
        $destaque = Curtain::with('collection')->inRandomOrder()->first();

        return view('collections.show', [
            'colecao' => $colecao,
            'cortinados' => $cortinados,
            'destaque' => $destaque,
        ]);
    }

    /**
     * Formulário de criação de coleção (apenas administrador).
     */
    public function create()
    {
        if (! Auth::user()->isAdmin) {
            return redirect()->route('collections.index')
                ->with('error', 'Acesso restrito a administradores.');
        }

        return view('collections.create');
    }

    /**
     * Guarda uma nova coleção na base de dados (apenas administrador).
     */
    public function store(StoreCollectionRequest $request)
    {
        $imgUrl = $request->input('img');

        if ($request->hasFile('img_file')) {
            $image = $request->file('img_file');
            $iname = 'colecao_' . time();
            $folder = 'img/colecoes';
            $fileName = $iname . '.' . $image->getClientOriginalExtension();
            $image->storeAs($folder, $fileName, 'public');
            $imgUrl = '/storage/' . $folder . '/' . $fileName;
        }

        $colecao = new Collection();
        $colecao->name = $request->name;
        $colecao->description = $request->description;
        $colecao->img = $imgUrl;
        $colecao->save();

        return redirect()->route('collections.show', $colecao->id)
            ->with('success', 'Coleção criada com sucesso!');
    }

    /**
     * Formulário de edição de coleção (reutiliza collections.create, apenas administrador).
     */
    public function edit($id)
    {
        if (! Auth::user()->isAdmin) {
            return redirect()->route('collections.index')
                ->with('error', 'Acesso restrito a administradores.');
        }

        $colecao = Collection::findOrFail($id);

        return view('collections.create', [
            'colecao' => $colecao,
        ]);
    }

    /**
     * Atualiza uma coleção existente (apenas administrador).
     */
    public function update(UpdateCollectionRequest $request, $id)
    {
        $colecao = Collection::findOrFail($id);

        $imgUrl = $colecao->img;

        if ($request->hasFile('img_file')) {
            $image = $request->file('img_file');
            $iname = 'colecao_' . time();
            $folder = 'img/colecoes';
            $fileName = $iname . '.' . $image->getClientOriginalExtension();
            $image->storeAs($folder, $fileName, 'public');
            $imgUrl = '/storage/' . $folder . '/' . $fileName;
        } elseif ($request->filled('img')) {
            $imgUrl = $request->input('img');
        }

        $colecao->name = $request->name;
        $colecao->description = $request->description;
        $colecao->img = $imgUrl;
        $colecao->save();

        return redirect()->route('collections.show', $colecao->id)
            ->with('success', 'Coleção atualizada com sucesso!');
    }

    /**
     * Elimina uma coleção da base de dados (apenas administrador).
     */
    public function destroy($id)
    {
        if (! Auth::user()->isAdmin) {
            return redirect()->route('collections.index')
                ->with('error', 'Acesso restrito a administradores.');
        }

        $colecao = Collection::findOrFail($id);
        $colecao->delete();

        return redirect()->route('collections.index')
            ->with('success', 'Coleção eliminada com sucesso!');
    }
}
