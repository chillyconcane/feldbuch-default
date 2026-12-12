<?php
/**
 * Title: agridoc Startseite
 * Slug: feldbuch-default/start
 * Categories: featured
 * Description: Startseite mit Illustration, Claim und Knöpfen zu Anmeldung und Funktionen.
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"24px","bottom":"40px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="padding-top:24px;padding-bottom:40px">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"24px"}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/agridoc-illustration-start.png' ) ); ?>" alt="agridoc: ein Dokument mit Keimling über Feldern" style="border-radius:24px"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":1,"textAlign":"center"} -->
<h1 class="wp-block-heading has-text-align-center">agridoc – Dokumentation leicht gemacht</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Flächen, Arbeiten und Pflanzenschutz im Betrieb festhalten, für die Kontrolle ausdrucken – ohne Papierstapel.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"align":"center","className":"fbd-free"} -->
<p class="has-text-align-center fbd-free"><strong>Einpersonenbetrieb gratis:</strong> 1 Benutzer und 2 verbundene Geräte je Betrieb. Keine Kreditkarte, keine versteckten Kosten.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/wp-login.php">Anmelden</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/funktionen/">Funktionen ansehen</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/hilfe/app-installieren/">App installieren</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
