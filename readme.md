# TC Kimlik Numarası Kontrolü (Validation of Turkish Identification Number)

T.C. Kimlik Numarasını resmi algoritmaya göre kontrol eden bir PHP paketi. Laravel'de `tckimlik` kuralıyla ya da `TcKimlikNo` rule nesnesiyle doğrudan kullanılabilir.

Paket yalnızca numaranın algoritmaya uygun olup olmadığına bakar; numaranın gerçekten birine ait olduğunu doğrulamaz.

## Gereksinimler

- PHP 8.2 veya üstü
- Laravel'le kullanacaksanız Laravel 10 veya üstü

## Kurulum

```
composer require epigra/tckimlik
```

## Kullanım

```php
use Epigra\TcKimlik;

TcKimlik::verify('10000000146');             // true
TcKimlik::verify(10000000146);               // true
TcKimlik::verify(['tcno' => '10000000146']); // true
TcKimlik::verify('10000000156');             // false
```

Dizi verdiğinizde `tcno` anahtarındaki değer, bu anahtar yoksa dizinin ilk elemanı kontrol edilir. String, integer ya da dizi dışındaki her girdi için sonuç `false` olur.

## Laravel

Service provider, Laravel'in package auto-discovery özelliğiyle kendiliğinden yüklenir; ayrıca bir yere eklemeniz gerekmez.

Kuralı string olarak kullanabilirsiniz:

```php
$request->validate([
    'tcno' => ['required', 'tckimlik'],
]);
```

Ya da rule nesnesiyle:

```php
use Epigra\Rules\TcKimlikNo;

$request->validate([
    'tcno' => ['required', new TcKimlikNo],
]);
```

### Hata mesajı

Varsayılan mesaj "Belirtilen T.C. Kimlik Numarası doğrulanamadı." şeklindedir. Değiştirmek için `lang/<dil>/validation.php` dosyasına şu satırı eklemeniz yeterli:

```php
'tckimlik' => ':attribute geçerli bir T.C. Kimlik Numarası değil.',
```

## 1.x'ten 2.0'a geçiş

- NVİ'nin SOAP doğrulama servisi kapandığı için `validate()` metodu kaldırıldı. Servis kapandıktan sonra bu metot her çağrıda `false` dönüyordu; yani doğru bilgileri de reddediyordu.
- `validate()` için ad ve soyadı büyük harfe çeviren `trUppercase()` metodu da kaldırıldı. Aynı sonucu intl eklentisiyle `Transliterator::create('tr-Upper')->transliterate($metin)` verir.
- Desteklenen en düşük sürümler artık PHP 8.2 ve Laravel 10.
- Service provider auto-discovery ile yüklendiği için `config/app.php` dosyasındaki `Epigra\TCKimlikServiceProvider::class` satırını silebilirsiniz.
- `verify()` artık sonunda satır sonu karakteri olan numaraları ve float, bool ya da null gibi girdileri reddediyor.
