# 112 Emergency Call & Intervention System

Această aplicație este o soluție web de tip **Client-Server** dezvoltată pentru gestionarea fluxului de **apeluri de urgență** și coordonarea resurselor de intervenție (**Poliție, Pompieri, Ambulanță**).

Sistemul permite operatorilor să înregistreze apeluri, dispecerilor să aloce echipaje, iar administratorilor să gestioneze utilizatorii și resursele sistemului.

---

# Structura Proiectului

- `/src` - Codul sursă al aplicației (PHP, HTML, CSS)
- `/database` - Scriptul SQL pentru exportul bazei de date
- `/docs` - Documentația tehnică a proiectului

---

# Tehnologii Utilizate

Aplicația a fost dezvoltată utilizând pachetul software **XAMPP**.

**Backend**
- PHP (server-side scripting)

**Bază de date**
- MySQL (gestionată prin phpMyAdmin)

**Server Web**
- Apache HTTP Server

**Frontend**
- HTML  
- CSS  

---

# Roluri și Funcționalități

Sistemul este securizat prin autentificare și oferă funcționalități diferite în funcție de rolul utilizatorului.

### Operator 112
- Adaugă apeluri de urgență
- Colectează datele apelantului
- Înregistrează locația incidentului

### Dispecer
- Alocă echipaje potrivite (ex: SMURD, Poliție)
- Monitorizează intervențiile
- Urmărește statusul cazurilor

### Administrator
- Gestionează conturile utilizatorilor
- Administrează echipele de intervenție
- Gestionează personalul operativ

---

# Arhitectura Bazei de Date

Baza de date este **normalizată** și conține **8 tabele principale**:

- `users` – gestiunea conturilor și rolurilor
- `apeluri` – detaliile apelurilor de urgență
- `interventii` – deciziile dispecerilor
- `echipe` – echipele de intervenție
- `membri` – personalul operativ
- `interventii_echipe` – asocierea echipelor la intervenții
- `urgente` – tipurile de urgențe
- `urgente_apeluri` – asocierea urgențelor la apeluri

### Relații importante
- Relații **Many-to-Many** între:
  - intervenții și echipe (`interventii_echipe`)
  - apeluri și tipuri de urgențe (`urgente_apeluri`)

---

# Instalare și Configurare

### 1️. Baza de date
1. Deschideți **phpMyAdmin**
2. Importați fișierul `.sql` din folderul:

```
/database
```

---

### 2️. Server Web
Copiați conținutul folderului `/src` în directorul: `xampp/htdocs/`


---

### 3. Rulare aplicație

Deschideți browser-ul și accesați:
```
http://localhost/proiect_112
```

---

# Securitate

Aplicația implementează:

- **Prepared Statements** pentru interogări SQL  
- Protecție împotriva **SQL Injection**
- Sistem de **autentificare și control al accesului bazat pe roluri**

---

# Analiză și Statistici

Sistemul include interogări SQL complexe pentru generarea de statistici în timp real, precum:

- Volumul apelurilor pe oră
- Topul orașelor după numărul de intervenții
- Distribuția tipurilor de urgențe

---

# Documentație

Documentația tehnică completă este disponibilă în folderul: `/docs`.


