res = 0
num = int(input("Entrez un entier positif : ")) 
while num >=0:
    res = res + (num % 2)
    num = num // 10
print(res)
