<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class ValoresData extends Dto
{
    public static $__mapFrom = array (
  'valorServicoPrestado' => 'vServPrest',
  'desconto' => 'vDescCondIncond',
        'deducaoReducao' => 'vDedRed',
        'ajusteBaseCalculo' => 'vAjusteBC',
        'tributacao' => 'trib'
);
    public static $__propertyTypes = array (
  'valorServicoPrestado' => '?ValorServicoPrestadoData',
  'desconto' => '?DescontoData',
        'deducaoReducao' => '?DeducaoReducaoData',
        'ajusteBaseCalculo' => '?AjusteBaseCalculoData',
        'tributacao' => '?TributacaoData'
);


    /**
     * Valor do serviço prestado.
     */
    public $valorServicoPrestado = null;

    /**
     * Descontos condicionados e incondicionados.
     */
    public $desconto = null;

    /**
     * Deduções e reduções da base de cálculo. Pacote 20260209.
     */
    public $deducaoReducao = null;

    /**
     * Ajuste da base de cálculo do ISSQN e/ou IBS/CBS.
     */
    public $ajusteBaseCalculo = null;

    /**
     * Informações sobre a tributação do serviço.
     */
    public $tributacao = null;
}
