import random

categories = [1, 2, 3, 4, 5, 6, 7]
publishers = ["Prentice Hall", "OReilly Media", "Packt Publishing", "Wiley", "Manning", "Apress"]
bindings = ["Paperback", "Hardcover"]
editions = ["First Edition", "Second Edition", "Third Edition"]

sql_statements = []
sql_statements.append("INSERT INTO books (category_id, name, author, publisher, isbn, price, language, pages, edition, binding, description, product_url, image_url, notes, is_recommended, rating, rating_count) VALUES")

values = []
for i in range(101, 151):
    category_id = random.choice(categories)
    name = f"Mock Advanced Programming Vol {i}"
    author = f"Jane Doe, John Smith {i}"
    publisher = random.choice(publishers) # Removed quote from OReilly
    isbn = f"9780{random.randint(100000000, 999999999)}"
    price = round(random.uniform(25.0, 150.0), 2)
    language = "English"
    pages = random.randint(200, 1000)
    edition = random.choice(editions)
    binding = random.choice(bindings)
    description = f"This is an auto-generated mock description for {name}. It contains in-depth analysis and tutorials for web development and software engineering."
    product_url = f"http://example.com/book/{isbn}"
    image_url = f"images/books/placeholder.png"
    notes = "Mock data generated for UI testing"
    is_recommended = random.choices([0, 1], weights=[0.7, 0.3])[0]
    rating = round(random.uniform(3.5, 5.0), 1)
    rating_count = random.randint(0, 200)
    
    val = f"({category_id}, '{name}', '{author}', '{publisher}', '{isbn}', {price}, '{language}', {pages}, '{edition}', '{binding}', '{description}', '{product_url}', '{image_url}', '{notes}', {is_recommended}, {rating}, {rating_count})"
    values.append(val)

sql = sql_statements[0] + "\n" + ",\n".join(values) + ";"

with open("c:/Users/Lenovo/Desktop/HKU/ICOM6034/lv-bookstore/database/50_mock_books.sql", "w", encoding="utf-8") as f:
    f.write(sql)

print('SQL script regenerated successfully')
