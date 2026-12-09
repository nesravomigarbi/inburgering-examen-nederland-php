# inburgering-examen-nederland

Data package from **[Inburgering Examen (inburgering-examen.nl)](https://inburgering-examen.nl/)**, an independent site that explains the Dutch inburgeringsexamen (A2, B1, KNM), the Staatsexamen NT2 and naturalisation, and has free practice exams. Dutch naturalisation statistics (CBS 1985-2025, IND 2021-2026), inburgeringsexamen and Staatsexamen NT2 pass rates, DUO Wi2013/Wi2021 progress data and naturalisation rules as CSV.

Interactive practice tool built on this dataset: [Inburgering Examen](https://inburgering-examen.nl/)

Data package for the dataset *Dutch Civic Integration Exam and Naturalisation: Official Pass Rates 2021–2026, DUO Progress Data and CBS Naturalisation Statistics 1985–2025* (version 1.0.0).

- **Source repository:** https://github.com/nesravomigarbi/inburgering-examen-nederland-2026
- **License:** CC BY 4.0 (see `LICENSE`)
- **DOI:** [![DOI](https://zenodo.org/badge/DOI/10.5281/zenodo.25002277.svg)](https://doi.org/10.5281/zenodo.25002277) [10.5281/zenodo.25002277](https://doi.org/10.5281/zenodo.25002277) (all versions: [10.5281/zenodo.25002276](https://doi.org/10.5281/zenodo.25002276))
- **Zenodo:** https://zenodo.org/records/25002277

It bundles CBS tables on every acquisition of Dutch nationality since 1985 (by procedure, and 2022–2025 by former nationality), IND naturalisation figures 2021 – August 2026, official pass rates of the inburgeringsexamen (A2/B1/B2, 2026) and the Staatsexamen NT2 (2021–2025), DUO progress data for the Wi2013 and Wi2021, and the naturalisation and exam rules.

## Install

```bash
composer require nesravomigarbi/inburgering-examen-nederland
```

## Usage

```php
use NesraVomigarbi\InburgeringExamenNederland\Dataset;

Dataset::naturalisations(2025, 'Totaal');   // 55987
Dataset::table('cvte_staatsexamen_nt2_afnames_slagingspercentages_2021_2025'); // any CSV as an array of rows
```

`table(name)` returns any bundled CSV; every value is a string exactly as in the CSV files. `naturalisations()` reads `cbs_verkrijging_nederlanderschap_jaar_regeling_1985_2025`: without `jaar` it returns rows, with `jaar` and `regeling` it returns one number.

## Tables

- `bronnen`
- `cbs_nationaliteitswijzigingen_vorige_nationaliteit_2022_2025`
- `cbs_verkrijging_nederlanderschap_jaar_regeling_1985_2025`
- `cbs_verkrijging_nederlanderschap_regeling_1985_2024`
- `cvte_staatsexamen_nt2_afnames_slagingspercentages_2021_2025`
- `duo_wi2013_examenniveau_cohort_doelgroep`
- `duo_wi2013_mediaan_inburgeringstijd_maanden`
- `duo_wi2013_voortgang_cohort_doelgroep`
- `duo_wi2021_instroom_gemeente_cohort_doelgroep`
- `duo_wi2021_instroom_uitstroom_leerroute_landelijk`
- `inburgeringsexamen_slagingspercentages_2026_kamerantwoord`
- `ind_naturalisatie_aanvragen_beslissingen_2021_2026`
- `regels_inburgering_naturalisatie`

Column descriptions and sources are in the [dataset README](https://github.com/nesravomigarbi/inburgering-examen-nederland-2026#readme).

## Sources

CBS StatLine 37199ned and 85630NED (CC BY 4.0); IND Jaarcijfers 2023–2025 and Tertaalcijfers januari–augustus 2026; CvTE Jaarverslag 2025; Kamerstuk 37035-XV nr. 3; DUO Voortgangscijfers Wi2013 (1 Jan 2026) and DUO Open Onderwijsdata WI 2021; Rijkswet op het Nederlanderschap; IND and DUO pages. The package is independent and not affiliated with any Dutch authority.

## Citation

> Vomigarbi, N. (2026). Dutch Civic Integration Exam and Naturalisation: Official Pass Rates 2021–2026, DUO Progress Data and CBS Naturalisation Statistics 1985–2025 (Version 1.0.0) [Data set]. Zenodo. https://doi.org/10.5281/zenodo.25002277

## Also available on

- [Zenodo (DOI 10.5281/zenodo.25002277)](https://doi.org/10.5281/zenodo.25002277)
- [Mendeley Data (DOI 10.17632/4fzbmpw2c8.1)](https://doi.org/10.17632/4fzbmpw2c8.1)
- [Hugging Face](https://huggingface.co/datasets/examen-civique-test/inburgering-examen-nederland-2026)
- [Kaggle](https://www.kaggle.com/datasets/nesravomigarbi/dutch-naturalisation-and-inburgering-exam-19852026)
- [GitHub](https://github.com/nesravomigarbi/inburgering-examen-nederland-2026)
- [DoltHub](https://www.dolthub.com/repositories/examen-civique-test/inburgering-examen-nl-2026)
- [Wikidata (Q142394867)](https://www.wikidata.org/wiki/Q142394867)
- [Tableau Public](https://public.tableau.com/app/profile/nesra.vomigarbi/viz/Netherlandsnaturalisations20102025InburgeringExamendataset/Sheet1)
- [Datawrapper](https://datawrapper.dwcdn.net/6O1rP/1/)
- [Flourish](https://public.flourish.studio/visualisation/31161822/)

Interactive practice tool built on this dataset: [Inburgering Examen](https://inburgering-examen.nl/)
