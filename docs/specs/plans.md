# Plans and prices

> **Status: updated on 2026-12-21** with the BASIC plan and the new items of CISMed (its
> `license-basic-and-demo.md` and `license-items.md`, in production since its pull request #408). Prices and features follow the owner's instructions exactly (constitution 6.1).

## 1. What and why

The plans page (`plans.php`) and the plans summary of the home page (`index.php`, `#plans`) show the
CISMed licenses a doctor or a clinic can buy, so a visitor can compare them and create an account.

## 2. The plans

| Plan | Price (MXN per month, VAT included) | Doctors | Nurses and assistants | Features included |
|---|---|---|---|---|
| Basic | $300 | 1 | No incluye | 7 |
| Classic | $400 | 1 | 1 | 12 |
| Master | $1,000 | 2 | 2 | 13 |
| Premium | $2,100 | 3 | Ilimitado | 13 |
| Gold | $3,500 | 5 | Ilimitado | 13 |
| Platinum | $4,900 | 7 | Ilimitado | 13 |
| Black | $7,000 | 10 | Ilimitado | 13 |

Every plan can be paid monthly, quarterly, half-yearly or yearly («Mensual, Trimestral, Semestral o
Anual»). Basic has no discount; Classic has one for the yearly payment; Master and up have one for the
quarterly, half-yearly and yearly payments. The page says which cycles have a discount, never the
percentages.

There is no free trial on the landing: CISMed's DEMO license is given only by ROOT, so the landing never
offers a trial or a demo a visitor can ask for on their own. The CUSTOM plans no longer exist; what a
license lacks is added to it as an item, which is what «¿Necesitas algo diferente?» leads to.

## 3. The features

`PLAN_FEATURES`, in this order. A plan's count marks the first features it includes; the rest show as
not included.

1. Agenda médica
2. Perfil y citas en línea en MediRed
3. Consulta externa y hojas de consulta especializadas
4. Receta electrónica
5. Almacenamiento ilimitado en la nube
6. Estadísticas y reportes
7. Notificaciones de citas vía correo electrónico (not an item in CISMed: every doctor has it)
8. Notificaciones vía WhatsApp (from Classic)
9. Recordatorios de citas (from Classic)
10. Reagendar citas por el paciente (from Classic)
11. Integración con Google Calendar (from Classic)
12. Inventario (from Classic)
13. Facturación electrónica (from Master)

The list is ordered by the first plan that has each feature, so every plan covers a run of the first
ones. A feature every plan includes goes before the ones some plans lack, and inserting one moves every
count.

The same tiers are said in the modules and the FAQ: Google Calendar, WhatsApp, the reminders and the
rescheduling by the patient «a partir del plan Classic», the inventory «a partir del plan Classic» and
the invoicing «a partir del plan Master».

## 4. The cards

- Each card shows the name, the price with «.00», «MXN al mes, IVA incluido», the doctors and the
  nurses and assistants, the features (included or not), and a «Crear cuenta» button to CISMed's
  sign-up (`account_link_attributes('plan_<name>')`).
- Basic, the entry plan, has a wide card of its own above the other six, with its features in two
  columns on desktop, so the grid of six closes in full rows (two rows of three, three of two). On the
  home strip the seven plans share one row on desktop; below it Basic spans the first row.
- Under the cards, «¿Necesitas algo diferente?» leads to the contact page.

## 5. Decisions taken with the owner

| Date | Decision |
|---|---|
| September 2026 | Six plans, four billing cycles with different discounts, «¿Necesitas algo diferente?» |
| October 2026 | Google Calendar under «Agenda médica» in every plan |
| 2026-10-04 | Inventory from Premium; prices raised twice (final list in section 2) |
| 2026-10-09 | SMS removed from the product and from every plan |
| 2026-10-23 | MediRed as a row included in every plan, never with a price of its own |
| 2026-12-21 | Basic ($300, 1 doctor, no staff) added; the notifications split into WhatsApp, reminders, rescheduling by the patient and Google Calendar, from Classic; inventory from Classic; invoicing from Master; the discounts said by cycle (from the app's handoff) |
