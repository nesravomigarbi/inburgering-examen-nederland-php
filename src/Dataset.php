<?php
declare(strict_types=1);

namespace NesraVomigarbi\InburgeringExamenNederland;

use InvalidArgumentException;

/** Dutch naturalisation statistics (CBS 1985-2025, IND 2021-2026), inburgeringsexamen and Staatsexamen NT2 pass rates, DUO Wi2013/Wi2021 progress data and naturalisation rules as CSV. */
final class Dataset
{
    public const VERSION = '1.0.0';
    public const HOMEPAGE = 'https://inburgering-examen.nl/';
    public const MAIN_TABLE = 'cbs_verkrijging_nederlanderschap_jaar_regeling_1985_2025';
    public const TABLES = ['bronnen', 'cbs_nationaliteitswijzigingen_vorige_nationaliteit_2022_2025', 'cbs_verkrijging_nederlanderschap_jaar_regeling_1985_2025', 'cbs_verkrijging_nederlanderschap_regeling_1985_2024', 'cvte_staatsexamen_nt2_afnames_slagingspercentages_2021_2025', 'duo_wi2013_examenniveau_cohort_doelgroep', 'duo_wi2013_mediaan_inburgeringstijd_maanden', 'duo_wi2013_voortgang_cohort_doelgroep', 'duo_wi2021_instroom_gemeente_cohort_doelgroep', 'duo_wi2021_instroom_uitstroom_leerroute_landelijk', 'inburgeringsexamen_slagingspercentages_2026_kamerantwoord', 'ind_naturalisatie_aanvragen_beslissingen_2021_2026', 'regels_inburgering_naturalisatie'];

    /** @var array<string, list<array<string, string>>> */
    private static array $cache = [];

    public static function rawCsv(string $name): string
    {
        $name = preg_replace('/\.csv$/', '', $name);
        if (!in_array($name, self::TABLES, true)) {
            throw new InvalidArgumentException("unknown table: $name");
        }
        return (string) file_get_contents(__DIR__ . '/../data/' . $name . '.csv');
    }

    /** @return list<array<string, string>> */
    public static function table(string $name): array
    {
        $name = preg_replace('/\.csv$/', '', $name);
        if (!isset(self::$cache[$name])) {
            $fh = fopen('php://memory', 'r+');
            fwrite($fh, self::rawCsv($name));
            rewind($fh);
            $head = fgetcsv($fh, 0, ',', '"', '');
            $rows = [];
            while (($r = fgetcsv($fh, 0, ',', '"', '')) !== false) {
                if ($r === [null]) { continue; }
                $rows[] = array_combine($head, array_pad($r, count($head), ''));
            }
            fclose($fh);
            self::$cache[$name] = $rows;
        }
        return self::$cache[$name];
    }

    /** @return int|null|list<array<string, string>> */
    public static function naturalisations(?int $jaar = null, ?string $regeling = null)
    {
        $rows = array_values(array_filter(self::table(self::MAIN_TABLE), static function (array $r) use ($jaar, $regeling): bool {
            return ($jaar === null || $r['jaar'] === (string) $jaar) && ($regeling === null || $r['regeling'] === $regeling);
        }));
        if ($jaar !== null && $regeling !== null) {
            return ($rows !== [] && $rows[0]['aantal'] !== '') ? (int) $rows[0]['aantal'] : null;
        }
        return $rows;
    }
}
