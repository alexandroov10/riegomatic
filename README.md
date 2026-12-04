<p align="center">
  <img src="Entrega/Logos/Logotip.png" alt="Logotip Riegomatic" width="180">
</p>

<h1 align="center">Riegomatic 🌱</h1>

<p align="center">
  Sistema de reg automàtic per a plantes amb <b>Arduino</b>, <b>Python</b>, <b>MySQL/MariaDB</b> i una <b>web en PHP</b> per controlar-lo a distància.
</p>

---

## 📋 Descripció

**Riegomatic** és un projecte de síntesi que automatitza el reg d'una planta. Un sensor d'humitat de terra connectat a un Arduino mesura constantment la humitat i, quan baixa del **40 %**, activa una bomba d'aigua a través d'un relé. Tota l'activitat (lectures d'humitat i regs) es desa en una base de dades i es pot consultar i controlar des d'una pàgina web.

### Funcionalitats

- 💧 **Reg automàtic**: la bomba s'encén quan la humitat és inferior al 40 % i s'apaga en superar-lo.
- 🖐️ **Control manual** des de la web: encendre, apagar o tornar al mode automàtic.
- ⏰ **Reg programat**: es pot programar una hora i un dia concret per regar.
- 📊 **Estadístiques**: última humitat registrada, historial de lectures i historial de regs amb la seva durada.
- 📟 **Pantalla LCD 20x4** que mostra la humitat actual i l'estat de la bomba.
- 👤 **Registre i inici de sessió** d'usuaris.
- 🧩 **Caixa impresa en 3D** per al dispositiu (`.stl`).

---

## 🏗️ Arquitectura

```
┌──────────────┐   Sèrie (COM5, 9600)   ┌───────────────────┐        ┌──────────────┐
│   Arduino    │ ─────── HUM: xx ─────▶ │  Scripts Python   │ ─────▶ │  MySQL /     │
│ sensor + relé│ ◀────── 1 / 0 / a ──── │                   │ ◀───── │  MariaDB     │
│  + LCD I2C   │                        └───────────────────┘        └──────┬───────┘
└──────────────┘                                  ▲                         │
                                                  │ shell_exec              │
                                         ┌────────┴─────────────────────────▼──┐
                                         │      Web PHP (XAMPP / Apache)       │
                                         └─────────────────────────────────────┘
```

| Comanda sèrie | Acció |
|---|---|
| `1` | Mode manual — bomba **encesa** |
| `0` | Mode manual — bomba **apagada** |
| `a` | Tornar al mode **automàtic** |

---

## 📁 Estructura del projecte

```
Entrega/
├── codiarduino/
│   └── codiarduino.ino          # Codi de l'Arduino (sensor, relé i LCD)
├── Scripts python/
│   ├── script_basedades.py      # Llegeix l'Arduino i desa humitat i regs a la BD
│   ├── script_hora.py           # Executa els regs programats a l'hora indicada
│   └── scriptcontrolreg.py      # Envia encendre / apagar / auto a l'Arduino
├── paginaweb/                   # Web (HTML, CSS, PHP)
│   ├── index.html               # Pàgina principal
│   ├── projecto.html            # Explicació del projecte
│   ├── qui som.html             # Membres de l'equip
│   ├── login.php / registre.php # Inici de sessió i registre
│   └── control_remot.php        # Panell de control i estadístiques
├── Logos/                       # Logotips del projecte
├── Model 3d Riegomatic (2).stl  # Model 3D de la caixa
└── riegoautomatic.sql           # Bolcat de la base de dades
```

---

## 🔌 Maquinari

- Arduino (UNO o compatible)
- Sensor capacitiu d'humitat de terra → pin **A3**
- Mòdul relé → pin **A1**
- Bomba d'aigua petita
- Pantalla LCD 20x4 amb mòdul I2C (adreça `0x27`)
- Caixa impresa en 3D

> El sensor està calibrat amb `valor_aire = 588` i `valor_aigua = 308`. Si el teu sensor dona altres valors, ajusta'ls a `codiarduino.ino`.

---

## 🚀 Instal·lació i posada en marxa

### 1. Arduino
1. Obre `Entrega/codiarduino/codiarduino.ino` amb l'Arduino IDE.
2. Instal·la la llibreria **LiquidCrystal_I2C**.
3. Puja el codi a la placa.

### 2. Base de dades
1. Instal·la [XAMPP](https://www.apachefriends.org/) i engega **Apache** i **MySQL**.
2. Des de phpMyAdmin, crea la base de dades `riegoautomatic` i importa `Entrega/riegoautomatic.sql`.

### 3. Web
Copia el contingut de `Entrega/paginaweb/` dins de `C:\xampp\htdocs` i obre `http://localhost/` al navegador.

> A `control_remot.php` la ruta de l'script de control està fixada a `C:\Projecte final sintesi\scriptcontrolreg.py`. Canvia-la per la ruta on tinguis l'script.

### 4. Scripts Python
```bash
pip install pyserial mysql-connector-python
```
Els scripts fan servir el port **COM5**; canvia'l si el teu Arduino està en un altre port.

```bash
python "Entrega/Scripts python/script_basedades.py"   # registre d'humitat i regs
python "Entrega/Scripts python/script_hora.py"        # regs programats
```

---

## 🗄️ Base de dades

| Taula | Contingut |
|---|---|
| `humetat` | Lectures d'humitat amb data i hora |
| `reg` | Historial de regs (inici, fi i durada en segons) |
| `horari_reg` | Regs programats (hora i dia) |
| `registre` | Usuaris registrats a la web |

> El bolcat inclou només un usuari d'exemple fictici.

---

## ⚠️ Notes

Projecte acadèmic pensat per a un entorn local. La connexió a la BD fa servir `root` sense contrasenya, les contrasenyes es guarden en text pla i algunes consultes no estan parametritzades, així que **no s'ha d'exposar a Internet** tal com està.

---

## 👥 Equip

| Membre | Rol |
|---|---|
| Iago Fernandez | Product Owner |
| Alexandro Ortega | Scrum Master |
| Marc Freixas | Documentació del projecte |
