<?php
/**
 * Problem-Sektion.
 *
 * @package KI_ProzessNavigator_Elementor
 */

$theme_uri = get_template_directory_uri();

$problem_cards = array(
    array(
        'title'        => __( 'Handwerk & Produktion', 'ki-prozessnavigator' ),
        'image'        => 'problem_handwerk_transparent.png',
        'description'  => __( 'Das Problem:', 'ki-prozessnavigator' ),
        'items'        => array(
            __( 'Mitarbeiter verbringen Stunden mit Angebotserstellung statt auf der Baustelle', 'ki-prozessnavigator' ),
            __( 'Rechnungen werden zu spät gestellt, Zahlungseingänge verzögern sich', 'ki-prozessnavigator' ),
            __( 'Wartungsprotokolle und Dokumentation kosten wertvolle Zeit', 'ki-prozessnavigator' ),
            __( 'Fachkräfte fehlen – und die vorhandenen sind mit Papierkram überlastet', 'ki-prozessnavigator' ),
        ),
        'consequence'  => __( 'Die Folge: Verlorene Umsätze, frustrierte Teams, verpasste Aufträge.', 'ki-prozessnavigator' ),
    ),
    array(
        'title'        => __( 'Praxen & Gesundheitswesen', 'ki-prozessnavigator' ),
        'image'        => 'problem_praxen_transparent.png',
        'description'  => __( 'Das Problem:', 'ki-prozessnavigator' ),
        'items'        => array(
            __( 'Patientenanfragen per E-Mail, Telefon und Formular – alles manuell bearbeitet', 'ki-prozessnavigator' ),
            __( 'Terminbestätigungen, Erinnerungen und Follow-ups kosten täglich Stunden', 'ki-prozessnavigator' ),
            __( 'Meeting-Protokolle und Dokumentationspflichten binden Ressourcen', 'ki-prozessnavigator' ),
            __( 'Personalmangel verschärft die Situation zusätzlich', 'ki-prozessnavigator' ),
        ),
        'consequence'  => __( 'Die Folge: Überlastetes Personal, lange Wartezeiten, unzufriedene Patienten.', 'ki-prozessnavigator' ),
    ),
    array(
        'title'        => __( 'KMUs & Allgemein', 'ki-prozessnavigator' ),
        'image'        => 'problem_kmu_transparent.png',
        'description'  => __( 'Das Problem:', 'ki-prozessnavigator' ),
        'items'        => array(
            __( 'Kundenanfragen bleiben liegen oder werden zu langsam bearbeitet', 'ki-prozessnavigator' ),
            __( 'Angebote werden manuell erstellt – fehleranfällig und zeitintensiv', 'ki-prozessnavigator' ),
            __( 'Reporting und Datenpflege (CRM/ERP) kosten wöchentlich Stunden', 'ki-prozessnavigator' ),
            __( 'Mitarbeiter verbringen mehr Zeit mit Verwaltung als mit Kernaufgaben', 'ki-prozessnavigator' ),
        ),
        'consequence'  => __( 'Die Folge: Ineffizienz, höhere Kosten, verlorene Wettbewerbsfähigkeit.', 'ki-prozessnavigator' ),
    ),
);
?>

<section class="problem-section" id="problem">
    <div class="container">
        <div class="section-header">
            <h2><?php esc_html_e( 'Diese Herausforderungen kennen Sie – und wir lösen sie', 'ki-prozessnavigator' ); ?></h2>
            <p class="section-intro"><?php esc_html_e( 'Der Fachkräftemangel trifft KMUs, Handwerksbetriebe und Praxen besonders hart. Gleichzeitig wächst die administrative Last: E-Mails, Angebote, Rechnungen, Dokumentation – alles manuell, fehleranfällig und zeitraubend. Das muss nicht sein.', 'ki-prozessnavigator' ); ?></p>
        </div>

        <div class="problem-grid">
            <?php foreach ( $problem_cards as $card ) : ?>
                <div class="problem-card">
                    <div class="problem-icon">
                        <img src="<?php echo esc_url( $theme_uri . '/assets/images/' . $card['image'] ); ?>" alt="<?php echo esc_attr( $card['title'] ); ?>" class="problem-icon-img" loading="lazy" width="160" height="160" />
                    </div>
                    <h3><?php echo esc_html( $card['title'] ); ?></h3>
                    <div class="problem-content">
                        <p><strong><?php echo esc_html( $card['description'] ); ?></strong></p>
                        <ul>
                            <?php foreach ( $card['items'] as $item ) : ?>
                                <li><?php echo esc_html( $item ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <p class="problem-consequence"><strong><?php echo esc_html( $card['consequence'] ); ?></strong></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
