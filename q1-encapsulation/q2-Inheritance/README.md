# Question 2: Inheritance – Campus Shop Products

## Introduction

This program demonstrates inheritance in PHP using a campus shop product system. It contains different types of products, including food items, electronic items and smartphones.

## Classes Used

### 1. Product

Product is the parent class. It contains the common properties of all products:

- name
- price
- SKU

It also contains the following methods:

- getSku()
- getPrice()
- getSummary()
- applyDiscount()

### 2. FoodItem

FoodItem extends Product. It adds an expiry date and an isExpired() method to check whether a food item has expired.

### 3. ElectronicItem

ElectronicItem extends Product. It adds warrantyMonths to represent the warranty period of an electronic product.

### 4. SmartPhone

SmartPhone extends ElectronicItem. It adds storageGB to represent the storage capacity of a smartphone.

## Why SmartPhone Can Access $this->name but Not $this->sku

The name property is protected in the Product class. Protected properties can be accessed inside the parent class and its subclasses.

However, the SKU property is private. Private properties can only be accessed directly inside the class where they are declared.

Therefore, SmartPhone can access $this->name but cannot directly access $this->sku.

SmartPhone can still retrieve the SKU using the public getSku() method inherited from Product.

## Meaning of the Final Keyword

The final keyword prevents a method from being overridden by a child class.

In this assignment, getSku() is declared final in Product. This means FoodItem cannot override it.

## Testing the Final Method

When I tried to override getSku() inside FoodItem, PHP produced an error similar to:

Fatal error: Cannot override final method Product::getSku()

This happens because getSku() was declared final in the Product class.

The final keyword protects the original method from being changed by subclasses.

## Conclusion

This project demonstrates inheritance by allowing FoodItem, ElectronicItem and SmartPhone to reuse properties and methods from their parent classes.

It also demonstrates method overriding, protected and private access modifiers, the final keyword and instanceof.php