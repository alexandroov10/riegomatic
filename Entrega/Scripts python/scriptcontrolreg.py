# Importació de les llibreries necessàries
import serial
import sys
import time

# Si no hi ha cap argument es mostra un error
if len(sys.argv) < 2:
    print("Error")
    sys.exit(1)

accio = sys.argv[1]
port = 'COM5'
arduino = serial.Serial(port, 9600)
time.sleep(2)

# Si l'accio es encendre s'envia '1' a l'arduino
if accio == 'encendre':
    arduino.write(b'1')
# Si l'accio es apagar s'envia '0' a l'arduino
elif accio == 'apagar':
    arduino.write(b'0')
# Si l'accio es auto s'envia 'a' a l'arduino
elif accio == 'auto':
    arduino.write(b'a')  # tornar a mode automàtic

# Tancar la connexió amb l'arduino
arduino.close()
