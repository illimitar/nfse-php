<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class IbscbsData extends Dto
{
    public static $__mapFrom = array (
  'indicadorUsoConsumoPessoal' => 'indFinal',
  'codigoIndicadorOperacao' => 'cIndOp',
  'chavesNfseReferenciadas' => 'gRefNFSe.refNFSe',
  'destinatario' => 'dest',
  'imovel' => 'imovel',
  'bensMoveis' => 'bensMoveis',
  'condominios' => 'condominios',
  'cst' => 'valores.trib.CST',
  'codigoClassificacaoTributaria' => 'valores.trib.cClassTrib',
  'codigoCreditoPresumido' => 'valores.trib.gIBSCBS.cCredPres',
  'cstTributacaoRegular' => 'valores.trib.gIBSCBS.gTribRegular.CSTReg',
  'codigoClassificacaoTributariaRegular' => 'valores.trib.gIBSCBS.gTribRegular.cClassTribReg',
  'percentualDiferimentoUf' => 'valores.trib.gIBSCBS.gDif.pDifUF',
  'percentualDiferimentoMunicipal' => 'valores.trib.gIBSCBS.gDif.pDifMun',
  'percentualDiferimentoCbs' => 'valores.trib.gIBSCBS.gDif.pDifCBS',
  'tipoOperacao' => 'tpOper',
  'tipoEnteGovernamental' => 'tpEnteGov',
        'finalidadeNfse' => 'finNFSe',
        'documentosReembolso' => 'valores.gReeRepRes.documentos',
        'indicadorDestinatario' => 'indDest'
);
    /** @var array */
    public static $__castWith = array (
  'codigoIndicadorOperacao' => array (
    'caster' => 'Nfse\\Support\\DTO\\EnumCaster',
    'args' => array (
      'enumType' => 'Nfse\\Enums\\CodigoIndicadorOperacao'
    )
  ),
  'tipoOperacao' => array (
    'caster' => 'Nfse\\Support\\DTO\\EnumCaster',
    'args' => array (
      'enumType' => 'Nfse\\Enums\\TipoOperacaoRtc'
    )
  ),
  'tipoEnteGovernamental' => array (
    'caster' => 'Nfse\\Support\\DTO\\EnumCaster',
    'args' => array (
      'enumType' => 'Nfse\\Enums\\TipoEnteGovernamental'
    )
  ),
  'indicadorDestinatario' => array (
    'caster' => 'Nfse\\Support\\DTO\\EnumCaster',
    'args' => array (
      'enumType' => 'Nfse\\Enums\\IndicadorDestinatario'
    )
  ),
  'bensMoveis' => array (
    'caster' => 'Nfse\\Support\\DTO\\ArrayCaster',
    'args' => array (
      'itemType' => 'Nfse\\Dto\\Nfse\\BemMovelData'
    )
  ),
  'documentosReembolso' => array (
    'caster' => 'Nfse\\Support\\DTO\\ArrayCaster',
    'args' => array (
      'itemType' => 'Nfse\\Dto\\Nfse\\ReembolsoDocumentoData'
    )
  )
);
    public static $__propertyTypes = array (
  'indicadorUsoConsumoPessoal' => '?int',
  'codigoIndicadorOperacao' => '?string',
  'tipoOperacao' => '?TipoOperacaoRtc',
  'chavesNfseReferenciadas' => '?array',
  'tipoEnteGovernamental' => '?TipoEnteGovernamental',
        'finalidadeNfse' => '?string',
        'documentosReembolso' => '?array',
        'indicadorDestinatario' => '?IndicadorDestinatario',
  'destinatario' => '?TomadorData',
  'imovel' => '?ImovelData',
  'bensMoveis' => '?array',
  'condominios' => '?CondominioData',
  'cst' => '?string',
  'codigoClassificacaoTributaria' => '?string',
  'codigoCreditoPresumido' => '?string',
  'cstTributacaoRegular' => '?string',
  'codigoClassificacaoTributariaRegular' => '?string',
  'percentualDiferimentoUf' => '?float',
  'percentualDiferimentoMunicipal' => '?float',
  'percentualDiferimentoCbs' => '?float'
);


    /**
     * Indicador da finalidade da emissão de NFS-e. Pacote 20260209, dentro de IBSCBS.
     */
    public $finalidadeNfse = null;

    /**
     * Indica operação de uso ou consumo pessoal (art. 57).
     * 0 - Não
     * 1 - Sim
     */
    public $indicadorUsoConsumoPessoal = null;

    /**
     * Código indicador da operação de fornecimento.
     * Seis dígitos da tabela CodigoIndicadorOperacao.
     */
    public $codigoIndicadorOperacao = null;

    /**
     * Tipo de Operação com Entes Governamentais ou outros serviços sobre bens imóveis.
     */
    public $tipoOperacao = null;

    /**
     * Chaves de acesso das NFS-e referenciadas.
     *
     * @var string[]|null
     */
    public $chavesNfseReferenciadas = null;

    /**
     * Tipo de ente governamental.
     * Informado apenas no caso de compras governamentais.
     */
    public $tipoEnteGovernamental = null;

    /**
     * A respeito do destinatário dos serviços.
     */
    public $indicadorDestinatario = null;

    /**
     * Dados do destinatário do serviço.
     * Só deve ser identificado quando indDest = 1.
     */
    public $destinatario = null;

    /**
     * Operações relacionadas a bens imóveis, exceto obras.
     */
    public $imovel = null;

    /**
     * Documentos de reembolso, repasse ou ressarcimento. Pacote 20260209.
     *
     * @var ReembolsoDocumentoData[]|null
     */
    public $documentosReembolso = null;

    /**
     * Bens móveis objeto de locação.
     *
     * @var BemMovelData[]|null
     */
    public $bensMoveis = null;

    /**
     * Operações de condomínio. Schema 20261124. Somente para o subitem 99.05.
     */
    public $condominios = null;

    /**
     * Código de Situação Tributária do IBS e da CBS.
     */
    public $cst = null;

    /**
     * Código de Classificação Tributária do IBS e da CBS.
     */
    public $codigoClassificacaoTributaria = null;

    /**
     * Código e classificação do crédito presumido do IBS e da CBS.
     */
    public $codigoCreditoPresumido = null;

    /**
     * Código de Situação Tributária do IBS e da CBS de tributação regular.
     */
    public $cstTributacaoRegular = null;

    /**
     * Código da Classificação Tributária do IBS e da CBS de tributação regular.
     */
    public $codigoClassificacaoTributariaRegular = null;

    /**
     * Percentual de diferimento para o IBS estadual.
     */
    public $percentualDiferimentoUf = null;

    /**
     * Percentual de diferimento para o IBS municipal.
     */
    public $percentualDiferimentoMunicipal = null;

    /**
     * Percentual de diferimento para a CBS.
     */
    public $percentualDiferimentoCbs = null;

    /** @var bool */
    private $cstCaminhoAntigo = false;

    /** @var bool */
    private $classificacaoCaminhoAntigo = false;

    public function cstVeioCaminhoAntigo(): bool
    {
        return $this->cstCaminhoAntigo;
    }

    public function classificacaoVeioCaminhoAntigo(): bool
    {
        return $this->classificacaoCaminhoAntigo;
    }

    /**
     * @param array $input
     * @return array
     */
    protected function normalizeInput(array $input)
    {
        $this->cstCaminhoAntigo = $this->textoPreenchido($input, 'valores.trib.gIBSCBS.CST');
        $this->classificacaoCaminhoAntigo = $this->textoPreenchido($input, 'valores.trib.gIBSCBS.cClassTrib');

        return parent::normalizeInput($input);
    }

    /**
     * @param array $input
     * @param string $caminho
     * @return bool
     */
    private function textoPreenchido(array $input, $caminho)
    {
        $atual = $input;
        foreach (explode('.', $caminho) as $chave) {
            if (! is_array($atual) || ! array_key_exists($chave, $atual)) {
                return false;
            }
            $atual = $atual[$chave];
        }

        return is_scalar($atual) && trim((string) $atual) !== '';
    }
}
