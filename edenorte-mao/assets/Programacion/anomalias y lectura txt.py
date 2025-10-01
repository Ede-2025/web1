import os
import shutil
import glob
import patoolib
import time

# ---------------------------------------------
# CONFIGURACIÓN
# ---------------------------------------------
source_folder = r"Z:\Informes Operaciones del Dia"   # Ruta donde están los .rar
destination_folder = r"C:\Users\sp17438\Desktop\Datos CESAR THOMAS"  # Nueva carpeta destino

tipos_filtrados = [
    "Anomalias de Facturacion",
    "Lectura Diaria"
]

# ---------------------------------------------
# FUNCIONES
# ---------------------------------------------
def wait_and_remove(filepath, retries=5, delay=1):
    for i in range(retries):
        try:
            os.remove(filepath)
            print(f"🗑️ Archivo eliminado: {filepath}")
            return True
        except PermissionError:
            print(f"🔄 Archivo en uso: {os.path.basename(filepath)} (intento {i+1}/{retries})")
            time.sleep(delay)
    print(f"⚠️ Archivo bloqueado, se omite: {filepath}")
    return False

def copy_and_extract(rar_path, new_output_name):
    rar_filename = os.path.basename(rar_path)
    dest_rar_path = os.path.join(destination_folder, rar_filename)

    shutil.copy2(rar_path, dest_rar_path)
    print(f"📦 Copiado: {rar_filename}")

    # Archivos existentes ANTES de extraer
    before_extract = set(os.listdir(destination_folder))

    print("📂 Extrayendo...")
    patoolib.extract_archive(dest_rar_path, outdir=destination_folder)

    # Archivos existentes DESPUÉS de extraer
    after_extract = set(os.listdir(destination_folder))

    # Solo los nuevos archivos extraídos
    new_files = after_extract - before_extract

    for file in new_files:
        full_path = os.path.join(destination_folder, file)
        if not full_path.lower().endswith(".rar"):
            ext = os.path.splitext(full_path)[1]
            final_name = os.path.join(destination_folder, f"{new_output_name}{ext}")

            # Si ya existe, lo eliminamos antes de renombrar
            if os.path.exists(final_name):
                os.remove(final_name)

            print(f"✏️ Renombrando '{file}' a '{os.path.basename(final_name)}'")
            os.rename(full_path, final_name)

    wait_and_remove(dest_rar_path)




# ---------------------------------------------
# 2) BUSCAR ÚLTIMOS ARCHIVOS POR TIPO FILTRADO
# ---------------------------------------------
tipos_encontrados = {}

for tipo in tipos_filtrados:
    patrones = glob.glob(os.path.join(source_folder, f"{tipo}*.rar"))
    if not patrones:
        print(f"⚠️ No se encontró ningún archivo para: {tipo}")
        continue

    archivo_reciente = max(patrones, key=os.path.getmtime)
    tipos_encontrados[tipo] = archivo_reciente

# ---------------------------------------------
# 3) PROCESAR CADA ARCHIVO
# ---------------------------------------------
for tipo, rar_path in tipos_encontrados.items():
    print(f"\n✅ Procesando: {os.path.basename(rar_path)}")
    copy_and_extract(rar_path, tipo)

print("\n✅ Proceso completado satisfactoriamente.")
