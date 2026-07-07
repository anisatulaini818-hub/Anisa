# =====================================
# PROGRAM MENENTUKAN BILANGAN GANJIL
# ATAU GENAP
# =====================================

# Meminta pengguna memasukkan sebuah bilangan
bilangan = int(input("Masukkan sebuah bilangan : "))

# Mengecek apakah bilangan habis dibagi 2
if bilangan % 2 == 0:
    print("\n====================================")
    print(f"  {bilangan} adalah BILANGAN GENAP")
    print("====================================")
else:
    print("\n====================================")
    print(f"  {bilangan} adalah BILANGAN GANJIL")
    print("====================================")