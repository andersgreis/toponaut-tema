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

## Booking-side med formular
- Opret en side der hedder **Booking** (WordPress laver automatisk slug'et `booking`).
- Temaet viser automatisk Brevo-bookingformularen på den side (skabelonerne `page-booking.php` + `brevo-form.html`).
- Tilføj "Booking" til menuen under *Udseende → Menuer*.

## Baggrund
- Hele sitet bruger dit billede `web_topo_bg_faded1.png` (topografiske streger på hvid) som baggrund, hentet direkte fra WP-mediearkivet: `https://toponaut.dk/wp-content/uploads/2026/11/web_topo_bg_faded1.png` — se `style.css` (variablen `--paper` er nu ren hvid `#ffffff` som fallback).

## Filer i temaet
- `style.css` — alle farver og layout (se CSS-variablerne øverst: --paper, --ink, --teal, --gold ...)
- `front-page.php` — forsiden (stort ord, value proposition, 3 personaer, CTA)
- `index.php` / `single.php` / `page.php` / `404.php` — blog og sider
- `assets/` — topografiske SVG-baggrunde og illustrationer
- Skrifttyper hentes fra Google Fonts (Anton + Inter) — kan skiftes i `functions.php`
