<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use App\Models\Tcc;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UsuarioLivrosController extends Controller
{
    /**
     * Exibe os detalhes cadastrais de um livro.
     */
    public function livro($id)
    {
        $livro = Livro::where('id_livro', $id)->firstOrFail();

        $capaUrl = $this->urlArquivo($livro->capa_livro ?? null);

        // Exibe automaticamente os demais campos cadastrados na tabela.
        $dadosCadastro = $this->montarDadosCadastro(
            $livro,
            [
                'id_livro',
                'titulo_livro',
                'autor_livro',
                'capa_livro',
                'status_livro',
                'avaliacao_livro',
            ]
        );

        return view('usuario.livros.show', compact(
            'livro',
            'capaUrl',
            'dadosCadastro'
        ));
    }

    /**
     * Exibe os detalhes cadastrais de um TCC.
     */
    public function tcc($id)
    {
        $tcc = Tcc::where('id_tcc', $id)->firstOrFail();

        $capaUrl = $this->urlArquivo($tcc->capa_tcc ?? null);

        $arquivoPdfUrl = $this->urlArquivo(
            $tcc->arquivo_pdf ?? null
        );

        $dadosCadastro = $this->montarDadosCadastro(
            $tcc,
            [
                'id_tcc',
                'titulo_tcc',
                'autor_tcc',
                'capa_tcc',
                'arquivo_pdf',
            ]
        );

        return view('usuario.tccs.show', compact(
            'tcc',
            'capaUrl',
            'arquivoPdfUrl',
            'dadosCadastro'
        ));
    }

    /**
     * Monta a URL de arquivos armazenados localmente ou externamente.
     */
    private function urlArquivo($arquivo)
    {
        if (empty($arquivo)) {
            return null;
        }

        if (Str::startsWith($arquivo, ['http://', 'https://'])) {
            return $arquivo;
        }

        $arquivo = preg_replace(
            '#^(storage/|public/)#',
            '',
            ltrim($arquivo, '/')
        );

        return Storage::disk('public')->url($arquivo);
    }

    /**
     * Busca os campos cadastrais existentes no modelo.
     *
     * Assim, os campos adicionais aparecem sem precisar
     * conhecer previamente todos os nomes das colunas.
     */
    private function montarDadosCadastro($modelo, array $ignorar = [])
    {
        $dados = [];

        $ignorar = array_merge($ignorar, [
            'created_at',
            'updated_at',
            'deleted_at',
        ]);

        foreach ($modelo->getAttributes() as $campo => $valor) {

            if (in_array($campo, $ignorar)) {
                continue;
            }

            // Não exibir caminhos de arquivos nem informações sensíveis.
            if (Str::contains(strtolower($campo), [
                'senha',
                'password',
                'token',
                'capa',
                'imagem',
                'arquivo',
                'pdf',
            ])) {
                continue;
            }

            if ($valor === null || $valor === '') {
                continue;
            }

            $nomeCampo = preg_replace(
                '/_(livro|tcc)_?$/i',
                '',
                $campo
            );

            $rotulo = Str::headline($nomeCampo);

            $dados[$rotulo] = is_scalar($valor)
                ? $valor
                : json_encode($valor, JSON_UNESCAPED_UNICODE);
        }

        return $dados;
    }
}
