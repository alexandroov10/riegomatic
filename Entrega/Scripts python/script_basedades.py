# Importació de les llibreries necessàries
import serial
import mysql.connector
import time
from datetime import datetime

# Connexió amb Arduino
arduino = serial.Serial('COM5', 9600)
time.sleep(2)

# Connexió amb la base de dades
conexio = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="riegoautomatic"
)
# Creació del cursor per executar les consultes
cursor = conexio.cursor()

# Control de l'estat de la bomba
temps_inici = None
id_registre = None

# Mentre l'arduino estigui enviant dades, llegim-les
while True:
    # Si hi ha dades disponibles a l'arduino, les llegim
    if arduino.in_waiting > 0:
        # Llegim la dada de l'arduino
        dada = arduino.readline().decode('utf-8').strip()

        
        if dada.startswith("HUM:"):
            try:
                # El valor es divideix per ":" i es neteja
                valor = dada.split(":")[1].strip().replace("%", "")
                # Si el valor es un número vàlid, el convertim a enter
                if valor.isdigit():
                    # Humetat es converteix a enter
                    humetat = int(valor)
                    print(f"Humetat: {humetat}")
                    # Inserim la humetat a la base de dades
                    sql = "INSERT INTO humetat (humetat, data) VALUES (%s, NOW())"
                    # S'executa la consulta amb el valor de humetat
                    cursor.execute(sql, (humetat,))
                    # Es fa commit per guardar els canvis
                    conexio.commit()
                    print(f"Humetat registrada: {humetat}")
                else:
                    print(f"[Avís] Valor de humetat no vàlid: '{valor}'")
            except (IndexError, ValueError) as e:
                print(f"[Error] Error llegint humetat: {e}")
        # Si la dada es "Bomba encesa" en dada i a id_registre és None, iniciem un registre
        elif "Bomba encesa" in dada and id_registre is None:
            # Variable per saber el temps d'inici del registre
            temps_inici = datetime.now()
            # Inserim el registre a la base de dades
            sql = "INSERT INTO reg (data_inici, data_fi) VALUES (%s, %s)"
            # S'executa la consulta amb el temps d'inici i cap data de fi
            cursor.execute(sql, (temps_inici, None))
            conexio.commit()
            # id_registre s'assigna l'últim ID insertat
            id_registre = cursor.lastrowid
            print(f"Reg iniciat, ID: {id_registre}")
        
        # Si la dada es "Bomba apagada" en dada i a id_registre no és None, finalitzem el registre
        elif "Bomba apagada" in dada and id_registre is not None:
            # Variable per calcular el temps final del regatge
            temps_fi = datetime.now() 
            # Calculem la duracio del reg
            duracio = int((temps_fi - temps_inici).total_seconds())
            # Actualitzem el registre amb la data de fi i la duració
            sql = "UPDATE reg SET data_fi = %s, duracio = %s WHERE id_reg = %s"
            cursor.execute(sql, (temps_fi, duracio, id_registre))
            conexio.commit()
            print(f"Reg finalitzat, ID: {id_registre}, Duració: {duracio} segons")
            id_registre = None
            temps_inici = None

    time.sleep(0.1)

# Tancament
cursor.close()
conexio.close()
arduino.close()
