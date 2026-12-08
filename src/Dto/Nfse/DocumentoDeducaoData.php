<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class DocumentoDeducaoData extends Dto
{
    public static $__mapFrom = array(
        'chaveNfse' => 'chNFSe',
        'chaveNfe' => 'chNFe',
        'codigoMunicipioNfseMunicipal' => 'NFSeMun.cMunNFSeMun',
        'numeroNfseMunicipal' => 'NFSeMun.nNFSeMun',
        'codigoVerificacaoNfseMunicipal' => 'NFSeMun.cVerifNFSeMun',
        'numeroNfNfs' => 'NFNFS.nNFS',
        'modeloNfNfs' => 'NFNFS.modNFS',
        'serieNfNfs' => 'NFNFS.serieNFS',
        'numeroDocumentoFiscal' => 'nDocFisc',
        'numeroDocumentoNaoFiscal' => 'nDoc',
        'tipoDeducaoReducao' => 'tpDedRed',
        'descricaoOutrasDeducoes' => 'xDescOutDed',
        'dataEmissaoDocumento' => 'dtEmiDoc',
        'valorDedutivelRedutivel' => 'vDedutivelRedutivel',
        'valorDeducaoReducao' => 'vDeducaoReducao',
        'fornecedor' => 'fornec',
    );

    /** @var array */
    public static $__castWith = array(
        'tipoDeducaoReducao' => array(
            'caster' => 'Nfse\\Support\\DTO\\EnumCaster',
            'args' => array(
                'enumType' => 'Nfse\\Enums\\TipoDeducaoReducao',
            ),
        ),
    );

    public static $__propertyTypes = array(
        'chaveNfse' => '?string',
        'chaveNfe' => '?string',
        'codigoMunicipioNfseMunicipal' => '?string',
        'numeroNfseMunicipal' => '?string',
        'codigoVerificacaoNfseMunicipal' => '?string',
        'numeroNfNfs' => '?string',
        'modeloNfNfs' => '?string',
        'serieNfNfs' => '?string',
        'numeroDocumentoFiscal' => '?string',
        'numeroDocumentoNaoFiscal' => '?string',
        'tipoDeducaoReducao' => '?TipoDeducaoReducao',
        'descricaoOutrasDeducoes' => '?string',
        'dataEmissaoDocumento' => '?string',
        'valorDedutivelRedutivel' => '?float',
        'valorDeducaoReducao' => '?float',
        'fornecedor' => '?FornecedorData',
    );

    /**
     * Chave de NFS-e.
     */
    public $chaveNfse = null;

    /**
     * Chave de NF-e.
     */
    public $chaveNfe = null;

    /**
     * Código IBGE do município emissor da NFS-e municipal antiga.
     */
    public $codigoMunicipioNfseMunicipal = null;

    /**
     * Número da NFS-e municipal antiga, com 15 dígitos.
     */
    public $numeroNfseMunicipal = null;

    /**
     * Código de verificação da NFS-e municipal antiga.
     */
    public $codigoVerificacaoNfseMunicipal = null;

    /**
     * Número da NF ou NFS não eletrônica, com 7 dígitos.
     */
    public $numeroNfNfs = null;

    /**
     * Modelo da NF ou NFS não eletrônica, com 15 dígitos.
     */
    public $modeloNfNfs = null;

    /**
     * Série da NF ou NFS não eletrônica.
     */
    public $serieNfNfs = null;

    /**
     * Número do documento fiscal usado na dedução.
     */
    public $numeroDocumentoFiscal = null;

    /**
     * Número do documento não fiscal usado na dedução.
     */
    public $numeroDocumentoNaoFiscal = null;

    /**
     * Número do documento fiscal usado na dedução.
     */
    #[MapFrom('nDocFisc')]
    public ?string $numeroDocumentoFiscal = null;

    /**
     * Número do documento não fiscal usado na dedução.
     */
    #[MapFrom('nDoc')]
    public ?string $numeroDocumentoNaoFiscal = null;

    /**
     * Tipo de dedução/redução.
     */
    public $tipoDeducaoReducao = null;

    /**
     * Descrição de outras deduções.
     */
    public $descricaoOutrasDeducoes = null;

    /**
     * Data de emissão do documento.
     */
    public $dataEmissaoDocumento = null;

    /**
     * Valor dedutível/redutível.
     */
    public $valorDedutivelRedutivel = null;

    /**
     * Valor de dedução/redução.
     */
    public $valorDeducaoReducao = null;

    /**
     * Informações do fornecedor.
     */
    public $fornecedor = null;
}
