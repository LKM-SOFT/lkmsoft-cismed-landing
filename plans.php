<?php
$page = [
    'slug'        => 'plans',
    'title'       => 'Planes',
    'heading'     => 'Planes para cada tamaño de consultorio',
    'lead'        => 'Elige el plan según cuántos médicos y asistentes trabajan contigo. Todos los planes incluyen la agenda, el expediente y las recetas',
    'description' => 'Planes y precios de CISMed: 7 licencias desde $300 MXN al mes con IVA incluido, para consultorios de 1 a 10 médicos, con pago mensual, trimestral, semestral o anual.',
];

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/page-header.php';

/** Name, price and limits of a plan card */
function plan_card_header(array $plan): void
{
    ?>
                                <h3><?= e($plan['name']) ?></h3>
                                <p class="plan-price">$<?= number_format($plan['price']) ?><span>.00</span></p>
                                <p class="plan-price-note">MXN al mes, IVA incluido</p>

                                <ul class="plan-limits">
                                    <li><i data-lucide="stethoscope"></i><span>Médicos: <strong><?= e((string) $plan['doctors']) ?></strong></span></li>
                                    <li><i data-lucide="users"></i><span>Enfermeros(as) y asistentes: <strong><?= e($plan['assistants']) ?></strong></span></li>
                                </ul>
    <?php
}

/** Every feature of PLAN_FEATURES, marked as included or not for the plan */
function plan_card_features(array $plan): void
{
    ?>
                                <ul class="plan-features">
                                    <?php foreach (PLAN_FEATURES as $index => $feature): ?>
                                        <?php $isIncluded = $index < $plan['included']; ?>
                                        <li class="<?= $isIncluded ? 'is-included' : 'is-excluded' ?>">
                                            <?php if ($isIncluded): ?>
                                                <i data-lucide="circle-check"></i>
                                            <?php else: ?>
                                                <i data-lucide="circle-x"></i>
                                            <?php endif; ?>
                                            <span><?= e($feature) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
    <?php
}

/** The "create account" button of a plan card */
function plan_card_button(array $plan): void
{
    ?>
                                <a <?= account_link_attributes('plan_' . mb_strtolower($plan['name'])) ?> class="btn-main w-100">
                                    <span>Crear cuenta</span>
                                </a>
    <?php
}

// The entry plan gets a wide card of its own, so the other six close the grid in full rows
$entryPlan = PLANS[0];
$plans = array_slice(PLANS, 1);
?>

        <!-- plans section start -->
        <section class="plans-section section-t-space section-b-space">
            <div class="container">
                <div class="billing-cycles" data-aos="fade-up" data-aos-duration="800">
                    <span class="billing-cycles-icon"><i data-lucide="calendar-clock"></i></span>
                    <div>
                        <h2>Paga como mejor te convenga</h2>
                        <?php
                        $cycles = array_map(static fn (string $cycle): string => '<strong>' . e(mb_strtolower($cycle)) . '</strong>', BILLING_CYCLES);
                        $lastCycle = array_pop($cycles);
                        ?>
                        <p>
                            Todos los planes se pueden contratar en modalidad <?= implode(', ', $cycles) ?> o <?= $lastCycle ?>.
                            Desde Classic, el pago anual tiene descuento, y desde Master también el trimestral y el semestral
                        </p>
                    </div>
                </div>

                <article class="plan-card plan-card-entry" data-aos="fade-up" data-aos-duration="500">
                    <div class="plan-card-entry-summary">
                        <?php plan_card_header($entryPlan); ?>
                        <?php plan_card_button($entryPlan); ?>
                    </div>
                    <?php plan_card_features($entryPlan); ?>
                </article>

                <div class="row g-4">
                    <?php foreach ($plans as $plan): ?>
                        <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-duration="500">
                            <article class="plan-card">
                                <?php plan_card_header($plan); ?>
                                <?php plan_card_features($plan); ?>
                                <?php plan_card_button($plan); ?>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="plans-custom" data-aos="fade-up" data-aos-duration="600">
                    <span class="plans-custom-icon"><i data-lucide="message-circle-more"></i></span>
                    <div>
                        <h2>¿Necesitas algo diferente?</h2>
                        <p>Si tu clínica necesita más médicos, otra combinación de funciones o un esquema distinto, escríbenos y lo revisamos contigo</p>
                    </div>
                    <a href="<?= url('contact') ?>" class="btn-outline"><span>Contáctanos</span></a>
                </div>
            </div>
        </section>
        <!-- plans section end -->

<?php
require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
?>
