import mysql.connector
from datetime import datetime
import serial
import time

# Definim l'ultim regat sense cap valor
ultim_regat = set()

# Connexió amb Arduino
conexio = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="riegoautomatic"
)
try:
    # Mentre l'arduino estigui enviant dades, llegim-les
    while True:
        ara = datetime.now()
        hora_actual = ara.strftime("%H:%M")
        dia_actual = ara.strftime("%Y-%m-%d")
        print("Dia actual:", dia_actual)
        print("Hora actual:", hora_actual)

        #Reabrir conexión y cursor en cada iteración para garantizar frescura de datos
        conn = mysql.connector.connect(
            host="localhost",
            user="root",
            password="",
            database="riegoautomatic"
        )
        cursor = conn.cursor()

        cursor.execute("SELECT hora, dia FROM horari_reg WHERE dia = %s OR dia = 'tots'", (dia_actual,))
        resultats = cursor.fetchall()
        conn.close()  #Cerramos conexión para evitar saturar el servidor

        for hora, dia in resultats:
            hora_programada = str(hora)[:5]
            clau = (hora_programada, dia)

            if hora_actual == hora_programada and clau not in ultim_regat:
                print("És hora de regar:", hora_programada, "per al dia:", dia)

                try:
                    arduino = serial.Serial('COM5', 9600)
                    time.sleep(2)
                    arduino.write(b'1')
                    time.sleep(5)
                    arduino.write(b'0')
                    arduino.close()
                    print("Reg finalitzat")
                except Exception as e:
                    print(f"Error durant el reg: {e}")

                ultim_regat.add(clau)

        # Neteja: mantenim només els que no són de l’hora actual
        ultim_regat = {x for x in ultim_regat if x[0] != hora_actual}

        time.sleep(5)

except KeyboardInterrupt:
    print("Script aturat manualment.")


