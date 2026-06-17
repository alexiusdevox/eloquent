# EloquEnt — Diario di sviluppo

Piattaforma di **Green Computing**: monitoraggio impronta di carbonio (CO₂),
efficienza energetica e geolocalizzazione dei nodi infrastrutturali, con
certificazione della **sovranità dei dati (data residency) UE / GDPR**.

**Stack:** Laravel 13 · PHP 8.4 · PostgreSQL (Alwaysdata).

---

## ⚠️ Nota importante sull'ambiente (PHP locale)

Sul tuo PC ci sono **due** PHP installate:

| Binario | pgsql? | Note |
|---|---|---|
| `C:\Users\gabri\.config\herd-lite\bin\php.exe` | ❌ no | È il primo sul PATH → `php` "nudo" usa questo |
| `C:\php\php.exe` (8.4.0) | ✅ sì | Ha `pdo_pgsql`, è quella che parla con Postgres |

➡️ **Usa sempre `C:\php\php.exe` per i comandi artisan**, es:
```powershell
& "C:\php\php.exe" artisan migrate
& "C:\php\php.exe" artisan serve
```
Oppure (consigliato, una volta sola): metti `C:\php` **prima** di herd-lite
nel PATH di Windows, così `php` punta a quella giusta.

---

## ✅ Fatto finora (≈50% del backbone)

### 1. Migrazione `nodes`
`database/migrations/..._create_nodes_table.php`

Colonne: `name`, `provider?`, `country_code` (`char(2)` ISO), `latitude?`,
`longitude?` (`decimal(9,6)`), `power_watts?`, `carbon_intensity?`
(gCO₂/kWh), `is_active`, timestamps.

**Perché queste scelte**
- `char(2)` per il codice paese: campo chiave per la data residency, lunghezza fissa.
- `decimal` (non `float`) per coordinate e intensità: niente errori di arrotondamento binario su dati di misura.
- CO₂ **non** salvata: è un valore *derivato*, lo calcoliamo a runtime per evitare dati fuori sync.

### 2. Model `Node`
`app/Models/Node.php`

- Sintassi moderna Laravel 13: attributo `#[Fillable([...])]` sulla classe (non più la proprietà `$fillable`).
- `protected function casts()`: cast di tipi (`float`, `integer`, `boolean`).
- `const EU_COUNTRIES`: i 27 stati UE = fonte di verità per la conformità.
- Accessor (sintassi `Attribute::get`):
  - `$node->is_eu_compliant` → bool, `country_code ∈ EU_COUNTRIES`.
  - `$node->co2_per_hour` → `(Watt/1000) × carbon_intensity` = gCO₂/h.

### 3. Factory + Seeder
`database/factories/NodeFactory.php` · `database/seeders/DatabaseSeeder.php`

- 4 nodi **reali** (Frankfurt, Paris, Milano, Stockholm) con coordinate e intensità di carbonio realistiche delle rispettive reti elettriche.
- 8 nodi casuali via factory per popolare la mappa.

### 4. Controller + rotta
`app/Http/Controllers/NodeController.php` · `routes/web.php`

- `NodeController@index`: carica i nodi + metriche aggregate (CO₂ totale/ora, conteggio conformi UE).
- Rotta `/` → `nodes.index`.

### 5. Vista
`resources/views/nodes/index.blade.php`

- Pagina autonoma: 3 card riepilogo + tabella nodi con badge "UE ✓ / Extra-UE ✗".

**Test eseguito:** `migrate` + `db:seed` → **12 nodi**, CO₂/h totale ≈ **6840 g**, **12/12 conformi UE**. ✅

---

## ✅ Seconda metà — FATTA

### 6. Vincolo data residency (doppia difesa)
- `..._add_country_check_to_nodes.php`: **CHECK constraint** Postgres → il DB rifiuta fisicamente qualsiasi `country_code` fuori dai 27 UE, anche via SQL grezzo.
- `app/Http/Requests/NodeRequest.php`: validazione applicativa (`Rule::in(Node::EU_COUNTRIES)`) con messaggio dedicato. `prepareForValidation()` normalizza la checkbox `is_active` e forza il codice paese in maiuscolo.

### 7. CRUD completo
- `NodeController` ora è un **resource controller** (index/create/store/show/edit/update/destroy).
- `routes/web.php`: `Route::resource('nodes', ...)`, `/` → redirect a `nodes.index`.
- Viste: `_form.blade.php` (partial condiviso da create/edit), `create`, `edit` (con elimina), `show`.
- `is_active` gestita correttamente (checkbox non spuntata = `false` via `prepareForValidation`).

### 8. Mappa interattiva
- `nodes/index.blade.php`: **Leaflet + OpenStreetMap** via CDN (zero build). I punti sono calcolati nel controller (`$mapPoints`) e passati come `@json` — *non* dentro la direttiva Blade (vedi gotcha sotto).

### 9. Storico letture + grafico
- `..._create_readings_table.php` + model `Reading` (`belongsTo` Node, `hasMany` su Node).
- Seeder: 24 letture orarie/nodo (bulk `insert`).
- `nodes/show.blade.php`: grafico **Chart.js** (CDN) a doppio asse — consumo (W) e CO₂ (g/h) nel tempo.

### 10. Layout condiviso
- `layouts/app.blade.php`: header/nav + flash messages + stack `head`/`scripts`. Tutte le viste lo estendono.
- *Auth: rimandata* — non richiesta per il core. `NodeRequest::authorize()` ritorna `true` per ora.

### 11. Certificato di conformità GDPR
- `ComplianceController` + `compliance/index.blade.php`: report con esito (conforme/non), elenco nodi fuori UE e conformi. **Stampabile → PDF** con `window.print()` e `@media print` — nessuna libreria PDF.

**Test end-to-end eseguito** (server su :8001):
- `/nodes`, `/nodes/{id}`, `/nodes/create`, `/compliance` → tutti **200**.
- POST nodo IT valido → creato. POST nodo `US` → **bloccato** dalla validazione. ✅
- CHECK constraint Postgres applicato a livello DB. ✅

---

### 🐛 Gotcha incontrato (e risolto)
La direttiva Blade `@json(...)` **non gestisce** un array `[...]` dentro un'arrow
function multilinea → errore *"Unclosed '['"*. Soluzione: costruire i dati nel
controller e passare la variabile già pronta a `@json($var)`. (Logica nel
controller, non nella vista — anche più pulito.)

---

## ⏭️ Idee per il futuro (non ancora fatte)
- Autenticazione + ruoli (admin/viewer).
- Tabella `providers` separata se servirà gestirli come entità.
- Campionamento reale delle letture (job schedulato) invece dei dati seed.
- Export CSV/PDF "vero" del certificato (se `window.print` non basta).

> `ponytail:` niente auth, niente tabella providers, niente PDF-lib finché non
> servono davvero. Leaflet e Chart.js via CDN: zero toolchain npm.

---

## Comandi utili

```powershell
& "C:\php\php.exe" artisan serve         # avvia su 127.0.0.1:8000
& "C:\php\php.exe" artisan migrate:fresh --seed   # reset DB + dati di test
& "C:\php\php.exe" artisan tinker        # console interattiva
```
