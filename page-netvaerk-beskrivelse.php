<?php
/*
Template Name: Netværk-beskrivelse (bruges også via rewrite-URL /hvad-er-tvaeraestetiske-netvaerk/)
*/
get_header();
?>
  <section class="section tone-a">
    <div class="wrap">
      <h2>Hvad er Det Tværæstetiske Netværk?</h2>
      <p><strong>Det Tværæstetiske Netværk er et faciliteret fagligt udviklingsfællesskab for 12 professionelle kunstnere fra forskellige kunstfelter.</strong> Netværket løber over 6-8 sessioner på Statens Værksteder for Kunst i København og tilrettelægges og faciliteres af Anders Greis, TopoNaut.</p>

      <h3>Hvad er procesfaglighed?</h3>
      <p>Procesfaglighed er den del af de kunstneriske fagligheder, der ligger over og mellem de konkrete håndværksmæssige færdigheder - evnen til at arbejde med intention, intuition, innovation, metodeudvikling og de mange valg, der udgør vejen fra inspiration til færdigt værk. Øget procesfaglighed giver et sprog for processen, styrker handlekraften og gør kunstnerens arbejdsliv mere bæredygtigt.</p>

      <h3>Formål &amp; udbytte</h3>
      <p>Formålet er at udvikle deltagernes procesfaglighed, facilitere krydsbefrugtning på tværs af kunstarter og skabe øget handlekraft, trivsel og bæredygtighed i den enkeltes kunstneriske praksis. Deltagerne får et nyt og mere præcist sprog for egen praksis, indgående kendskab til egne og andres metoder samt et tværfagligt netværk på højt fagligt niveau.</p>

      <h3>Form &amp; indhold</h3>
      <p>6-8 sessioner hos Statens Værksteder for Kunst med 2-3 ugers mellemrum. Hver session varer ca. 6 timer med procesfaglige oplæg, procesåbninger hvor deltagerne fremlægger en igangværende kunstnerisk proces, faciliteret feedback og refleksion fra gruppen samt forankring i egen praksis. Mellem sessionerne arbejdes der med proceslog og i det online Wunderkammer. I den udvidede model tilføjes ResonansRum (online check-in mellem sessioner) og individuel 1:1-sparring med facilitatoren.</p>

      <h3>Samarbejdsorganisationer</h3>
      <p>Pt. deltager AUTOR/KODA, Dansk Forfatterforening og Danske Dramatikere. Netværket foregår på Statens Værksteder for Kunst. Det Tværæstetiske Netværk blev gennemført som pilotprojekt i foråret 2026 - evalueringen dokumenterede betydelig udvikling i deltagernes procesfaglighed, øget handlekraft og forbedret trivsel. Næste netværk planlægges i 2027.</p>

      <h3 id="tilmelding">Få besked når tilmeldingen åbner</h3>
      <p>Skriv dig op her, så får du direkte besked, når tilmeldingen til det næste Tværæstetiske Netværk åbner. Du forpligter dig ikke til noget ved at skrive dig op.</p>
      <?php
      $mailingliste = get_template_directory() . '/brevo-mailingliste.html';
      if (file_exists($mailingliste)) {
        include $mailingliste;
      }
      ?>
    </div>
    <a class="to-top" href="#top">&uarr;</a>
  </section>
<?php
get_footer();
