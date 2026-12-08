<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;
use Spatie\DataTransferObject\Attributes\MapFrom;

class CancelamentoData extends Dto
{
    /** Literal exato do enum xDesc em TE101101 (tiposEventos_v1.01.xsd). */
    public const DESCRICAO_XML = 'Cancelamento de NFS-e';

    public static $__mapFrom = array(
        'descricao' => 'xDesc',
        'codigoMotivo' => 'cMotivo',
        'motivo' => 'xMotivo',
    );
    public static $__propertyTypes = array(
        'descricao' => '?string',
        'codigoMotivo' => '?string',
        'motivo' => '?string',
    );

    public $descricao = null;

    public $codigoMotivo = null;

    public $motivo = null;
}