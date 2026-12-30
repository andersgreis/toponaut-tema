# toponaut-tema

WordPress-tema til **TopoNaut** (offentligt GitHub-repo).

## Smutvej 1 — installer/opdater direkte fra GitHub i WordPress (anbefalet)
1. Installer plugin'et **GitHub Updater** (gratis, af Andy Fragen): i WordPress gå til *Plugins → Tilføj nyt*, søg på "GitHub Updater", installer og aktivér.
2. Hvis du allerede har TopoNaut via zip: aktivér først et andet tema i *Udseende → Temaer*, og slet den gamle TopoNaut.
3. Gå til *GitHub Updater → Install Theme* og indsæt: `https://github.com/andersgreis/toponaut-tema` → klik Install → Aktivér temaet.
4. Fremover: når der kommer en ny version, står der "Opdatering tilgængelig" på temaet — ét klik (eller slå auto-opdatering til under temaet). Ingen download/upload.
   - Repo'et er offentligt, så der skal ikke bruges login. Hvis du gør det privat senere, skal plugin'en have et token.

## Smutvej 2 — manuel upload af zip
1. Download nyeste zip i mappen `releases/` (fx `toponaut-v1.46.zip`).
2. *Udseende → Temaer* → aktivér et andet tema → slet gamle TopoNaut → *Tilføj nyt → Upload tema* → vælg zip → Installer nu → Aktivér.
3. Hard refresh i browseren: Ctrl+Shift+R (Windows) / Cmd+Shift+R (Mac).

## Filstruktur i repoet
- Temaets filer ligger i roden: `style.css`, `front-page.php`, `assets/`, `brevo-form.html` osv.
- `releases/` — zip-filer klar til manuel upload (versionsnummer i filnavnet)

## Efter installation (gælder begge smutveje)
- Webstedstitel (det store ord på forsiden) og tagline: *Indstillinger → Generelt*
- Menu i venstre side (i bunden på mobil): *Udseende → Menuer*
- Statisk forside: *Indstillinger → Læsning*
- Booking-formularen ligger som sektion nederst på forsiden (`#booking`); koden ligger i `brevo-form.html`
- "Procesfaglighed"-siden aktiveres ved at oprette en side med titlen Procesfaglighed
- Farver ligger som variabler øverst i `style.css` (--paper, --ink, --teal, --gold)
- Skrifttyper: Google Fonts (Anton + Inter) via `functions.php`
- **Menu** (venstre side): *Udseende → Menuer* — slet gamle punkter, tilføj brugerdefinerede links:
  - Hjem → `/`
  - Book en samtale → `/#booking`
  - Procesfaglighed → `/#procesfaglighed`
  - Om → `/#om`
  - Kontakt → `/#kontakt`
- **Procesfaglighed-teksten redigeres i WP**: opret en side med titlen **Procesfaglighed** — sektionen på forsiden henter automatisk teksten fra den side (*Sider → Procesfaglighed → rediger*)
- **Kontakt-sektionen** (`#kontakt`) på forsiden sender beskeder via WP-mail til anders@toponaut.dk OG anders@kunstnercoaching.dk. Hvis mails ikke når frem, installer plugin'et **WP Mail SMTP**

## Undersider: Det Tværæstetiske Netværk

Opret følgende sider under **Sider → Tilføj ny**:

1. **Det Tværæstetiske Netværk** (slug: `det-tvaeraestetiske-netvaerk`) — vælg skabelon **"Tværæstetisk Netværk"**. Indeholder beskrivelse + tilmeldingsknap + mailingliste (Brevo-formular i `brevo-mailingliste.html`).
2. **Wunderkammer 2026** — publiceret, **adgangskode: `procesomproces`** (feltet "Adgangskode" på siden).
3. **Wunderkammer 2027** — **kladde** (publiceres senere), samme adgangskode.
4. **Internt - organisationer** — adgangskode: `Processen`.

**Menu:** I *Udseende → Menuer (hovedmenu)* opret overordnet punkt **"Tværæstetiske Netværk"** → `/hvad-er-tvaeraestetiske-netvaerk/`, og læg følgende underpunkter ind (brug "Individuelle links" til ankeret):
- **Få besked om Det Tværæstetiske Netværk** → `https://toponaut.dk/hvad-er-tvaeraestetiske-netvaerk/#tilmelding` (lander direkte på Brevo-formularen)
- **Wunderkammer 2026** (siden "Wunderkammer")
- **Login for kunstnerorganisationer** (siden "Det tværæstetiske netværk")

På desktop vises underpunkterne som vandret rullegardin; på mobil som underpunkter i burgermenuen. Bemærk: `/hvad-er-tvaeraestetiske-netvaerk/` er en rewrite-URL bygget ind i temaet (v1.41+) - findes ikke som WP-side.

**Mailingliste:** Opret formular i Brevo (liste: "Tilmelding åbner") og læg embed-koden i `brevo-mailingliste.html` i temaet.

## Nye sektioner (v1.11)
- Sektionerne skifter nu mellem to halvtransparente nuancer (`.tone-a` hvid 42%, `.tone-b` tyrkis 6%) — baggrundsbilledet skinner igennem.
- **Samarbejdspartnere** (`#samarbejdspartnere`): logoer i `assets/logo-*.png`, alle samme højde (44px desktop / 36px mobil), gråtonede og diskret. Udskift ved at lægge nye filer i `assets/`.
- **Vidnesbyrd** (`#vidnesbyrd`): to YouTube-videoer med autoplay uden lyd (`mute=1&autoplay=1&loop=1`). Skift video-ID i `front-page.php` (`youtube.com/embed/<ID>`). Skriftlige vidnesbyrd kan senere lægges i `.quotes`-containeren.
