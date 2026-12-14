# TopoNaut — WordPress-tema

## Sådan installerer du temaet
1. Download dette repo som ZIP (på GitHub: grøn "Code"-knap → "Download ZIP").
2. Pak ZIP'en ud — du får en mappe, fx `toponaut-tema-main`, som indeholder mappen `toponaut`.
3. Zip selve `toponaut`-mappen (højreklik på mappen → "Komprimer"/"Send til ZIP").
4. Log ind i WordPress-admin → **Udseende → Temaer → Tilføj nyt → Upload tema**.
5. Vælg din ZIP → **Installer nu** → **Aktivér**.

## Sådan retter du indholdet bagefter
- **Det kæmpe ord på forsiden** = dit webstedsnavn: *Indstillinger → Generelt → Webstedstitel*.
- **Underteksten på forsiden** = tagline: *Indstillinger → Generelt → Tagline*.
- **Forsideteksten**: opret en side der hedder "Forside", skriv teksten, og sæt den som statisk forside under *Indstillinger → Læsning*.
- **Menuen i venstre side**: *Udseende → Menuer* → tilføj dine sider til "Hovedmenu".
- **CTA-knapperne** linker til `/booking/` — se næste punkt.

## Booking-sektion på forsiden
- Brevo-bookingformularen ligger nu som en sektion nederst på forsiden med id `#booking` (formularens kode ligger i `brevo-form.html`).
- CTA-knappen "Book en samtale" hopper blødt ned til sektionen.
- Skabelonen `page-booking.php` findes stadig, hvis du også vil kunne linke til en separat Booking-side.

## Procesfaglighed-side
- Opret en side der hedder **Procesfaglighed** (slug bliver automatisk `procesfaglighed`).
- Temaet viser automatisk en kort forklaring af begrebet procesfaglighed + dine kort (`assets/map-*.jpg`) via skabelonen `page-procesfaglighed.php`.
- Tilføj "Procesfaglighed" til menuen under *Udseende → Menuer*.

## Baggrund
- Hele sitet bruger `assets/topo-bg.png` (dit billede `web_topo_bg_faded1.png` — topografiske streger på hvid) som baggrund. Billedet følger nu med i temaet lokalt, så det ikke afhænger af en ekstern URL. Se `style.css` (`--paper` er ren hvid `#ffffff` som fallback).

## Filer i temaet
- `style.css` — alle farver og layout (se CSS-variablerne øverst: --paper, --ink, --teal, --gold ...)
- `front-page.php` — forsiden (stort ord, value proposition, 3 personaer, CTA)
- `index.php` / `single.php` / `page.php` / `404.php` — blog og sider
- `assets/` — topografiske SVG-baggrunde og illustrationer
- Skrifttyper hentes fra Google Fonts (Anton + Inter) — kan skiftes i `functions.php`
