<?php

namespace Nfse\Xml;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use InvalidArgumentException;

/**
 * Pacote de esquemas da DPS. A lista de lançamentos escolhe a versão.
 * Sem versão na chamada, a lista do ambiente escolhe o pacote pela data.
 */
final class SchemaDps
{
    const Producao = '20261020';
    const Homologacao = '20261124';

    /**
     * Data de lançamento e versão do pacote. A chave é o valor de TipoAmbiente.
     *
     * @var array<string, array<int, array{0: string, 1: string}>>
     */
    private static $lancamentos = array(
        '1' => array(
            array('09/02/2026', '20260209'),
            array('07/12/2026', '20261124'),
        ),
        '2' => array(
            array('20/10/2026', '20261020'),
            array('24/11/2026', '20261124'),
        ),
    );

    private function __construct()
    {
    }

    /**
     * @param mixed $ambiente
     * @param DateTimeInterface|null $data
     * @return string
     */
    public static function padrao($ambiente, $data = null)
    {
        if ($data === null) {
            $data = new DateTimeImmutable('today', new DateTimeZone('America/Sao_Paulo'));
        }
        $dia = $data->format('Y-m-d');
        $chave = (string) $ambiente;
        if (! isset(self::$lancamentos[$chave])) {
            throw new InvalidArgumentException('Ambiente não encontrado: '.$chave);
        }

        $versao = null;
        foreach (self::$lancamentos[$chave] as $par) {
            $dataLancamento = DateTimeImmutable::createFromFormat('!d/m/Y', $par[0]);
            if ($dataLancamento !== false && $dataLancamento->format('Y-m-d') <= $dia) {
                $versao = $par[1];
            }
        }

        if ($versao === null) {
            throw new InvalidArgumentException('Schema não encontrado: '.$chave);
        }

        return $versao;
    }

    /**
     * @param string|null $schema
     * @param mixed $ambiente
     * @param DateTimeInterface|null $data
     * @return string
     */
    public static function resolver($schema = null, $ambiente = null, $data = null)
    {
        if ($schema === null || $schema === '') {
            return self::padrao($ambiente, $data);
        }

        if (! self::conhecida($schema)) {
            throw new InvalidArgumentException('Schema não encontrado: '.$schema);
        }

        return $schema;
    }

    /**
     * @param string $versao
     * @return string
     */
    public static function pasta($versao)
    {
        if (! self::conhecida($versao)) {
            throw new InvalidArgumentException('Schema não encontrado: '.$versao);
        }

        $pasta = dirname(__DIR__, 2).'/references/schemas/'.$versao;
        if (! is_dir($pasta)) {
            throw new InvalidArgumentException('Schema não encontrado: '.$versao);
        }

        return $pasta;
    }

    /**
     * @param string $versao
     * @return bool
     */
    private static function conhecida($versao)
    {
        foreach (self::$lancamentos as $lista) {
            foreach ($lista as $par) {
                if ($par[1] === $versao) {
                    return true;
                }
            }
        }

        return false;
    }
}
