# dcit201-assignment2-php-22459827
Question 1
Difference between private and readonly
private controls visibility (who can access a property) only methods inside StudentRecord itself can read or write $scores, 
while external code is completely blocked from seeing or modifying it.

readonly controls immutability (whether a property can change after initialization)
once assigned in the constructor, a readonly property cannot be reassigned by anyone—not even inside the class itself.

Why $studentId is public and readonly while $scores is private
$studentId (public readonly) External callers such as transcripts, lecturers, or test scripts need to read the student's ID directly without needing a getter
while readonly guarantees the ID remains permanently fixed once the record is created.
$scores (private) The scores array must grow dynamically as new courses are added, so it cannot be readonly.
Making it private forces all updates to go through addScore(), ensuring course code formatting DCIT 201, score bounds 0 to 100, and duplicate checks are never bypassed.

Question 2
Why SmartPhone Can Use $this->name But Not $this->sku 
protected string $name A protected property can be accessed inside the declaring class (Product) and any subclass that extends it (ElectronicItem and SmartPhone), 
while staying hidden from outside code.
private string $sku A private property is strictly encapsulated inside Product alone. 
Even child and grandchild classes have no direct access to $this->sku and must read it through Product::getSku()

If you temporarily add this method to FoodItem.php and run php index.php;
public function getSku(): string
{
return "OVERRIDDEN-" . parent::getSku();
}
Error
Fatal error: Cannot override final method Product::getSku() in C:\Users\agyek\PhpstormProjects\untitled\dcit201-assignment2-php-22459827\q2-inheritance\FoodItem.php on line 25

In Product, getSku() is declared with the final modifier (final public function getSku(): string). 
In PHP, marking a method final locks its implementation so no subclass (FoodItem) can override or alter it, guaranteeing that every product's stock code is always returned consistently.

Question 3
How checkout() Gives Different Results Without Changing Its Code

Programming to an Interface: checkout(PaymentMethod $method, float $amount) accepts any object that implements the PaymentMethod contract,
which guarantees getName() and getFee($amount) exist.
Dynamic Binding (Late Binding): When checkout() executes $method->getFee($amount) and $method->getName(), PHP resolves the method call at
run time based on the actual object instance (MobileMoney, CardPayment, CashPayment, or BankTransfer).
Each class supplies its own fee calculation and name format, so checkout() stays short and unchanged.
 
I would add;
A new class (such as GiftVoucher implements PaymentMethod) that implements getName(): string and getFee(float $amount): float. 
A new GiftVoucher(...) instance wherever payment objects are created (e.g., in your $methods array in index.php).

I wouldn't change;
• The checkout() function itself.
• The PaymentMethod interface.
• Any existing payment classes (MobileMoney, CardPayment, CashPayment, BankTransfer).

Question 4
Why export() Is final while formatHeader() and formatRow() are abstract;
final public function export(array $rows) (The Fixed Algorithm) Every report follows the exact same sequence—extract the column keys, 
build the header, format each row, and append the footer. Marking export() as final locks this shared template so subclasses cannot accidentally skip the footer, alter the row loop, or break the export structure.
abstract formatHeader() and formatRow() (The Variable Steps) How a header or row looks depends entirely on the output format (CsvExporter uses commas, while MarkdownExporter uses # headings and | table pipes).
Making them abstract leaves the formatting details open and forces every concrete exporter subclass to implement them.

the interface, the abstract class and trait
Interface (Exportable): Defines the public contract (export(array $rows) and getFileExtension()) with no implementation, giving all exporters a shared type so functions like saveReport(Exportable $e, ...) can work with any exporter polymorphically.
Abstract Class (ReportExporter): Serves as the partial base implementation that holds shared properties ($title, $date), the fixed final export() template method, formatFooter(), and the abstract formatting methods that subclasses must complete.
Trait (Timestampable): Provides reusable implementation (stamp(string $date)) that can be mixed into classes via use to avoid code duplication without creating an inheritance relationship or defining a type.

