 The Aulab Post – Progetto Finale

Progetto finale realizzato per il corso **Hackademy – Aulab**.

Applicazione web sviluppata con **Laravel** che permette la gestione di articoli con ruoli differenziati:
- Author - password
- Revisor -password
- Admin   _password

---

## 🔧 Tecnologie utilizzate
- PHP 8.x
- Laravel 10
- MySQL
- Blade
- Laravel Breeze (autenticazione)
- Bootstrap / Tailwind

---

## 👥 Ruoli e credenziali di test

| Ruolo   | Email              | Password |
|--------|--------------------|----------|
| Admin  | admin@aulab.it     | password |
| Author | author@aulab.it    | password |
| Revisor| revisor@aulab.it   | password |

---

## 🧩 Funzionalità principali

### 👤 Author
- Creazione articoli
- Modifica ed eliminazione dei propri articoli
- Gli articoli creati non sono pubblici finché non vengono revisionati

### 🕵️ Revisor
- Accesso alla dashboard revisore
- Visualizzazione articoli in attesa di revisione
- Possibilità di accettare o rifiutare un articolo

### 🛡️ Admin
- Accesso completo ai contenuti
- Visualizzazione di tutti i post

### 🌍 Pubblico
- Visualizzazione solo degli articoli accettati
- Homepage accessibile senza login

---

## 🗂️ Installazione progetto

Clonare il repository:

```bash
git clone https://github.com/Hackademy-PartTime-62/the_aulab_post_-progetto_finale_bianca_roxana_vasile.git
Installare le dipendenze ed avviare il progetto:

bash
Copia codice
composer install
npm install
npm run dev
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
✅ Stato del progetto
Tutte le user stories richieste sono implementate

Sistema di ruoli funzionante

Flusso di revisione completo

Progetto pronto per la consegna finale


