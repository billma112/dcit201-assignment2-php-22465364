Name: Obey Kian Billma
Student ID: 22465364

### Question 2 – Inheritance

1. SmartPhone can access `$this->name` because it is protected in Product and inherited through ElectronicItem. It cannot access `$this->sku` because sku is private to Product.

2. The getSku() method is final, so attempting to override it in FoodItem causes a fatal error. PHP does not allow a child class to override a final method.

### Question 3 – Polymorphism

1. The checkout function produces different results because each payment class implements the same PaymentMethod interface but provides its own getName() and getFee() methods.

2. To add a GiftVoucher payment method, I would create a GiftVoucher class implementing PaymentMethod and define its getName() and getFee() methods. The checkout function would not need to change.