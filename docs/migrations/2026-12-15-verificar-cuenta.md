# Migración: 2026-12-15 — verificar la cuenta

## Motivo

El alta creaba la sesión al instante. Ahora el comprador tiene que abrir un enlace que llega al correo, y una misma IP no puede pedir altas sin límite.

## Cambios

`sql/updates/2026-12-15-verificar-cuenta.sql`

- `buyers.email_verified_at`: vacío hasta que abre el enlace. Las cuentas ya cargadas quedan con la fecha en que se crearon.
- `buyer_verifications`: guarda el hash del enlace y el vencimiento (24 horas). El enlace en claro no se guarda.
- `signup_attempts`: IP y fecha, para frenar altas y reenvíos. No guarda el correo ni la clave.

## Rollback

```sql
DROP TABLE signup_attempts;
DROP TABLE buyer_verifications;
ALTER TABLE buyers DROP COLUMN email_verified_at;
```

## Impacto en datos existentes

Las cuentas ya creadas siguen pudiendo entrar. Las nuevas no entran hasta abrir el correo.

## Aplicación en producción

- [x] Backup de la DB hecho (snapshot Hostinger `u550966134_galundesign.20261215195032` y dump en el home del servidor, fuera de `public_html`)
- [x] Aplicado en local y probado
- [x] Aplicado en producción
- [x] `project.md` actualizado
- [x] `sql/schema.sql` actualizado
