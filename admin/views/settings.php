<?php
/**
 * Design Cart Omnibus Price History for WooCommerce — widok ustawień admina
 *
 * Autor: Paweł Nosko
 * Firma: Design Cart
 * Adres strony firmowej: https://www.designcart.pl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var array<string,mixed> $settings */
$design_cart_omnibus_logo_url = DESIGN_CART_OMNIBUS_URL . 'assets/img/design-cart-logo-white.png';
?>
<div class="wrap design-cart-omnibus-admin">
	<?php settings_errors(); ?>

	<div class="design-cart-page">
		<div class="design-cart-hero">
			<div class="design-cart-hero__mesh"></div>
			<img class="design-cart-hero__logo" src="<?php echo esc_url( $design_cart_omnibus_logo_url ); ?>" alt="" aria-hidden="true" width="384" height="384">
			<div class="design-cart-hero__orb design-cart-hero__orb--1"></div>
			<div class="design-cart-hero__orb design-cart-hero__orb--2"></div>
			<div class="design-cart-hero__inner">
				<div class="design-cart-hero__row">
					<div class="design-cart-hero__brand">
						<span class="design-cart-hero__icon"><svg class="design-cart-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3v18M8 21h8M3.5 8h17"/><path d="M3.5 8 1 15h5L3.5 8zM20.5 8 18 15h5L20.5 8z"/></svg></span>
						<div>
							<p class="design-cart-hero__eyebrow">Design Cart</p>
							<h1 class="design-cart-hero__title"><?php esc_html_e( 'Design Cart Omnibus Price History for WooCommerce', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></h1>
						</div>
					</div>
					<div class="design-cart-hero__actions">
						<button type="submit" form="design-cart-omnibus-settings-form" class="design-cart-btn design-cart-btn--light">
							<svg class="design-cart-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 3h11l4 4v14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z"/><path d="M8 3v5h8M8 21v-6h8v6"/></svg> <?php esc_html_e( 'Zapisz', 'design-cart-omnibus-price-history-for-woocommerce' ); ?>
						</button>
					</div>
				</div>
				<ul class="design-cart-hero__bc">
					<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-admin' ) ); ?>"><?php esc_html_e( 'WooCommerce', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></a></li>
					<li><?php esc_html_e( 'Omnibus', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></li>
				</ul>
			</div>
		</div>

		<div class="design-cart-page__wrap">
			<div class="design-cart-form-card">
				<div class="design-cart-interface" id="designCartOmnibusInterface">
					<form
						method="post"
						action="options.php"
						class="design-cart-form design-cart-form--full"
						id="design-cart-omnibus-settings-form"
						novalidate
					>
						<?php settings_fields( 'design_cart_omnibus' ); ?>

						<nav class="design-cart-nav design-cart-tabs" role="tablist">
							<button type="button" class="design-cart-nav__btn design-cart-tabs__btn design-cart-active" data-design-cart-tab="tab-general" role="tab" aria-selected="true">
								<svg class="design-cart-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="3"/><path d="M12 2.5v2.5M12 19v2.5M2.5 12H5M19 12h2.5M5.1 5.1l1.8 1.8M17.1 17.1l1.8 1.8M18.9 5.1 17.1 6.9M6.9 17.1 5.1 18.9"/></svg> <?php esc_html_e( 'Ogólne', 'design-cart-omnibus-price-history-for-woocommerce' ); ?>
							</button>
							<button type="button" class="design-cart-nav__btn design-cart-tabs__btn" data-design-cart-tab="tab-texts" role="tab" aria-selected="false">
								<svg class="design-cart-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 19 12 5l7 14M8.2 14h7.6"/></svg> <?php esc_html_e( 'Teksty', 'design-cart-omnibus-price-history-for-woocommerce' ); ?>
							</button>
							<button type="button" class="design-cart-nav__btn design-cart-tabs__btn" data-design-cart-tab="tab-tools" role="tab" aria-selected="false">
								<svg class="design-cart-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 5 5"/></svg> <?php esc_html_e( 'Narzędzia', 'design-cart-omnibus-price-history-for-woocommerce' ); ?>
							</button>
						</nav>

						<div class="design-cart-form-card__body">
							<div id="tab-general" class="design-cart-tab-panel design-cart-active" role="tabpanel">
								<div class="design-cart-section-card design-cart-section">
									<div class="design-cart-section-card__head">
										<span class="design-cart-section-card__icon"><svg class="design-cart-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3v8"/><path d="M7.2 6.2a7.5 7.5 0 1 0 9.6 0"/></svg></span>
										<div>
											<h3 class="design-cart-section-card__title"><?php esc_html_e( 'Wyświetlanie', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></h3>
											<p class="design-cart-section-card__sub"><?php esc_html_e( 'Kontrola widoczności informacji Omnibus w sklepie', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></p>
										</div>
									</div>

									<label class="design-cart-toggle">
										<input
											class="design-cart-toggle__input"
											type="checkbox"
											name="<?php echo esc_attr( DESIGN_CART_OMNIBUS_OPTION ); ?>[enabled]"
											value="1"
											<?php checked( ! empty( $settings['enabled'] ) ); ?>
										>
										<span class="design-cart-toggle__track"></span>
										<span><?php esc_html_e( 'Włącz wyświetlanie informacji Omnibus', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></span>
									</label>

									<label class="design-cart-toggle" style="margin-top:1rem;">
										<input
											class="design-cart-toggle__input"
											type="checkbox"
											name="<?php echo esc_attr( DESIGN_CART_OMNIBUS_OPTION ); ?>[show_on_shop]"
											value="1"
											<?php checked( ! empty( $settings['show_on_shop'] ) ); ?>
										>
										<span class="design-cart-toggle__track"></span>
										<span><?php esc_html_e( 'Pokazuj także na listingu (sklep / kategorie)', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></span>
									</label>
								</div>

								<div class="design-cart-section-card design-cart-section">
									<div class="design-cart-section-card__head">
										<span class="design-cart-section-card__icon"><svg class="design-cart-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/><path d="M12 8v5l3 2"/></svg></span>
										<div>
											<h3 class="design-cart-section-card__title"><?php esc_html_e( 'Historia cen', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></h3>
											<p class="design-cart-section-card__sub"><?php esc_html_e( 'Okres przechowywania cen w plikach płaskich', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></p>
										</div>
									</div>

									<div class="design-cart-field">
										<label class="design-cart-label" for="design-cart-omnibus-retention"><?php esc_html_e( 'Liczba dni retencji', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></label>
										<input
											class="design-cart-input"
											type="number"
											id="design-cart-omnibus-retention"
											name="<?php echo esc_attr( DESIGN_CART_OMNIBUS_OPTION ); ?>[retention_days]"
											value="<?php echo esc_attr( (string) $settings['retention_days'] ); ?>"
											min="1"
											max="365"
											step="1"
											required
										>
										<p class="design-cart-hint"><?php esc_html_e( 'Domyślnie 30 dni zgodnie z dyrektywą Omnibus.', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></p>
									</div>
								</div>
							</div>

							<div id="tab-texts" class="design-cart-tab-panel" role="tabpanel">
								<div class="design-cart-section-card design-cart-section">
									<div class="design-cart-section-card__head">
										<span class="design-cart-section-card__icon"><svg class="design-cart-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 19 12 5l7 14M8.2 14h7.6"/></svg></span>
										<div>
											<h3 class="design-cart-section-card__title"><?php esc_html_e( 'Komunikaty', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></h3>
											<p class="design-cart-section-card__sub"><?php esc_html_e( 'Użyj {price} jako placeholdera ceny.', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></p>
										</div>
									</div>

									<div class="design-cart-field">
										<label class="design-cart-label" for="design-cart-omnibus-label"><?php esc_html_e( 'Tekst przy produkcie prostym', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></label>
										<input
											class="design-cart-input"
											type="text"
											id="design-cart-omnibus-label"
											name="<?php echo esc_attr( DESIGN_CART_OMNIBUS_OPTION ); ?>[label_text]"
											value="<?php echo esc_attr( (string) $settings['label_text'] ); ?>"
											placeholder="Najniższa cena z 30 dni przed obniżką: {price}"
										>
									</div>

									<div class="design-cart-field" style="margin-top:1rem;">
										<label class="design-cart-label" for="design-cart-omnibus-variation"><?php esc_html_e( 'Tekst przy wariancie', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></label>
										<input
											class="design-cart-input"
											type="text"
											id="design-cart-omnibus-variation"
											name="<?php echo esc_attr( DESIGN_CART_OMNIBUS_OPTION ); ?>[variation_text]"
											value="<?php echo esc_attr( (string) $settings['variation_text'] ); ?>"
											placeholder="Najniższa cena z 30 dni: {price}"
										>
									</div>
								</div>
							</div>

							<div id="tab-tools" class="design-cart-tab-panel" role="tabpanel">
								<div class="design-cart-section-card design-cart-section">
									<div class="design-cart-section-card__head">
										<span class="design-cart-section-card__icon"><svg class="design-cart-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 5 5"/></svg></span>
										<div>
											<h3 class="design-cart-section-card__title"><?php esc_html_e( 'Skan katalogu', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></h3>
											<p class="design-cart-section-card__sub"><?php esc_html_e( 'Inicjuje historię cen dla istniejących produktów i wariantów.', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></p>
										</div>
									</div>

									<p class="design-cart-hint" style="margin:0 0 1rem;">
										<?php esc_html_e( 'Użyj po instalacji na sklepie z gotowym katalogiem. Przy produktach w promocji zapisujemy cenę regularną jako bazę Omnibus.', 'design-cart-omnibus-price-history-for-woocommerce' ); ?>
									</p>

									<button type="button" class="design-cart-btn design-cart-btn--primary" id="design-cart-omnibus-scan-btn">
										<svg class="design-cart-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 12a8 8 0 1 1-2.2-5.5"/><path d="M20 4v6h-6"/></svg> <?php esc_html_e( 'Uruchom skan produktów', 'design-cart-omnibus-price-history-for-woocommerce' ); ?>
									</button>
								</div>
							</div>

							<div class="design-cart-actions">
								<button type="submit" class="design-cart-btn design-cart-btn--primary">
									<svg class="design-cart-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 3h11l4 4v14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z"/><path d="M8 3v5h8M8 21v-6h8v6"/></svg> <?php esc_html_e( 'Zapisz ustawienia', 'design-cart-omnibus-price-history-for-woocommerce' ); ?>
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<div class="design-cart-omnibus-modal" id="design-cart-omnibus-scan-modal" hidden aria-hidden="true">
		<div class="design-cart-omnibus-modal__backdrop" data-design-cart-omnibus-close></div>
		<div class="design-cart-omnibus-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="design-cart-omnibus-scan-title">
			<div class="design-cart-omnibus-modal__head">
				<h2 id="design-cart-omnibus-scan-title"><?php esc_html_e( 'Skan historii cen', 'design-cart-omnibus-price-history-for-woocommerce' ); ?></h2>
				<button type="button" class="design-cart-omnibus-modal__x" data-design-cart-omnibus-close aria-label="<?php esc_attr_e( 'Zamknij', 'design-cart-omnibus-price-history-for-woocommerce' ); ?>">
					<svg class="design-cart-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18"/></svg>
				</button>
			</div>
			<div class="design-cart-omnibus-modal__body">
				<div class="design-cart-omnibus-scan-loader" id="design-cart-omnibus-scan-loader" aria-hidden="false">
					<span class="design-cart-omnibus-scan-spinner"></span>
				</div>
				<p class="design-cart-omnibus-scan-status" id="design-cart-omnibus-scan-status"></p>
				<div class="design-cart-omnibus-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="design-cart-omnibus-progress">
					<div class="design-cart-omnibus-progress__bar" id="design-cart-omnibus-progress-bar"></div>
				</div>
				<p class="design-cart-omnibus-scan-meta" id="design-cart-omnibus-scan-meta"></p>
			</div>
			<div class="design-cart-omnibus-modal__foot">
				<button type="button" class="design-cart-btn design-cart-btn--secondary" id="design-cart-omnibus-scan-close" data-design-cart-omnibus-close disabled>
					<?php esc_html_e( 'Zamknij', 'design-cart-omnibus-price-history-for-woocommerce' ); ?>
				</button>
			</div>
		</div>
	</div>
</div>
