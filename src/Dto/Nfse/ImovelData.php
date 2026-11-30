<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class ImovelData extends Dto
{
    public static $__mapFrom = array (
  'inscricaoImobiliariaFiscal' => 'inscImobFisc',
  'codigoCib' => 'cCIB',
  'endereco' => 'end',
  'codigoMunicipio' => 'cMun',
  'locacao' => 'gLocacao',
  'unidadesImovel' => 'gUnidImob'
);
    /** @var array */
    public static $__castWith = array (
  'unidadesImovel' => array (
    'caster' => 'Nfse\\Support\\DTO\\ArrayCaster',
    'args' => array (
      'itemType' => 'Nfse\\Dto\\Nfse\\UnidadeImovelData'
    )
  )
);
    public static $__propertyTypes = array (
  'inscricaoImobiliariaFiscal' => '?string',
  'codigoCib' => '?string',
  'endereco' => '?EnderecoData',
  'codigoMunicipio' => '?string',
  'locacao' => '?LocacaoData',
  'unidadesImovel' => '?array'
);


    /**
     * Inscrição imobiliária fiscal. Pacote 20260209.
     */
    public $inscricaoImobiliariaFiscal = null;

    /**
     * Código do Cadastro Imobiliário Brasileiro. Pacote 20260209.
     */
    public $codigoCib = null;

    /**
     * Endereço do imóvel. Pacote 20260209.
     */
    public $endereco = null;

    /**
     * Código do município do imóvel (tabela do IBGE).
     */
    public $codigoMunicipio = null;

    /**
     * Locação, cessão onerosa ou arrendamento.
     */
    public $locacao = null;

    /**
     * Unidades imobiliárias objeto da operação.
     *
     * @var UnidadeImovelData[]|null
     */
    public $unidadesImovel = null;
}
