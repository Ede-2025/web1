import os
import win32com.client as win32

# Carpeta donde tienes tus archivos Excel
carpeta = r"C:\wamp64\www\edenorte-mao\assets\files"

# Extensiones válidas
extensiones = (".xls", ".xlsx", ".xlsm")

# Inicializa Excel
excel = win32.Dispatch("Excel.Application")
excel.Visible = False  # Cambiar a True si quieres ver lo que hace

for archivo in os.listdir(carpeta):
    if archivo.endswith(extensiones):
        ruta = os.path.join(carpeta, archivo)
        print(f"🔄 Abriendo: {ruta}")
        
        wb = excel.Workbooks.Open(ruta)
        try:
            # Actualizar 2 veces
            for i in range(2):
                print(f"  ▶ Actualización {i + 1} de 2...")
                wb.RefreshAll()
                excel.CalculateUntilAsyncQueriesDone()
            
            # Guardar cambios
            wb.Save()
            print(f"✅ Actualizado 2 veces: {archivo}")
        except Exception as e:
            print(f"⚠️ Error en {archivo}: {e}")
        finally:
            wb.Close(SaveChanges=True)

# Cerrar Excel
excel.Quit()
print("🚀 Proceso completado.")
