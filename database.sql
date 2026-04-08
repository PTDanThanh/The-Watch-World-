Table users {
  id int [pk, increment]
  email varchar(100) [unique]
  phone varchar(20)
  first_name varchar(50)
  last_name varchar(50)
  address text
  password varchar(255) // Đảm bảo đủ độ dài cho Bcrypt hash
  role varchar(20) [default: 'customer']
}

Table categories {
  id int [pk, increment]
  category_name varchar
}

Table products {
  id int [pk, increment]
  product_name varchar
  category_id int 
  price decimal
  stock int
  movement varchar [note: 'Quartz, Automatic, Manual']
  case_material varchar [note: 'Stainless Steel, 18k Gold, etc.']
  case_size varchar [note: 'Ví dụ: 40mm, 36mm']
  short_description text
  description text
}

Table product_images {
  id int [pk, increment]
  product_id int 
  filename varchar
}

Table orders {
  id int [pk, increment]
  code_id varchar
  payment varchar
  note text
  created_date datetime
  updated_date datetime
  user_id int 
  address text
  phone varchar
  VAT decimal
  subtotal decimal
  shipping_fee decimal
  total decimal
}

Table order_items {
  id int [pk, increment]
  order_id int 
  product_id int 
  quantity int
  price decimal
}

// Thiết lập quan hệ (Khởi tạo đường nối)
Ref: products.category_id > categories.id
Ref: product_images.product_id > products.id
Ref: orders.user_id > users.id
Ref: order_items.order_id > orders.id
Ref: order_items.product_id > products.id