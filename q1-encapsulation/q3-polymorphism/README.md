# Question 3: Polymorphism – Checkout Payment Methods

## Introduction

This project demonstrates polymorphism in PHP using an online checkout system.

The system accepts four payment methods:
- Mobile Money
- Card Payment
- Cash Payment
- Bank Transfer

Each payment method has its own name and transaction fee.

## Classes and Interface

### 1. Network Enum

The Network enum contains three mobile money networks:
- MTN
- Telecel
- AirtelTigo

### 2. PaymentMethod Interface

The PaymentMethod interface defines two methods:

- getName()
- getFee()

Every payment class must implement these methods.

### 3. MobileMoney

This class accepts a network and phone number. It charges a 1% transaction fee and validates the phone number.

### 4. CardPayment

This class accepts a card number. It charges a 2.5% fee and displays only the last four digits of the card.

### 5. CashPayment

This class represents cash payments and charges no transaction fee.

### 6. BankTransfer

This class accepts a bank name and charges a flat fee of GHS 3.50.

## How Checkout Uses Polymorphism

The checkout() function accepts any object that implements the PaymentMethod interface.

It calls getName() and getFee() without checking the actual class of the object.

Each object provides its own implementation of these methods. This allows the same checkout() function to produce different results for different payment methods.

This is polymorphism because different objects respond differently to the same method calls.

## Supporting a New Payment Type

For example, if I want to introduce a GiftVoucher payment method, I would:

1. Create a new GiftVoucher class.
2. Make it implement the PaymentMethod interface.
3. Implement getName() and getFee().
4. Add the new GiftVoucher object to the payments array.

I would not need to change the existing checkout() function or the other payment classes.

## Conclusion

This project demonstrates polymorphism through interfaces and different payment implementations. It makes the checkout system flexible and easy to extend.