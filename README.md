# Vampiro: Edad Oscura — Proyecto educativo de OOP en PHP 8.4

Un pequeño proyecto para aprender los fundamentos de la **Programación Orientada a Objetos** en PHP, usando como tema el juego de rol *Vampiro: Edad Oscura* de White Wolf. El script principal instancia dos vampiros de clanes distintos y los hace combatir por turnos hasta que uno de ellos es destruido, imprimiendo cada paso por pantalla.

El objetivo NO es hacer un juego real, sino tener una base de código pequeña, legible y que toque de forma explícita todos los conceptos básicos de la OOP.

---

## Requisitos

- Docker (recomendado)
- Opcionalmente, PHP 8.4 y Composer en local.

## Cómo ejecutarlo

```bash
make build    # construye la imagen Docker con PHP 8.4 y dependencias
make run      # lanza el combate (app.php)
make test     # corre la suite de PHPUnit
make shell    # abre una shell dentro del contenedor
make clean    # borra la imagen
```

Si prefieres ejecutarlo sin Docker:

```bash
composer install
php app.php
vendor/bin/phpunit
```

---

## Estructura del proyecto

```
vampire-oop/
├── app.php                  # Entrypoint: crea 2 vampiros y lanza el duelo
├── composer.json            # Define namespace Vampire\ -> src/ (PSR-4)
├── Dockerfile               # Imagen PHP 8.4 + Composer
├── Makefile                 # Atajos: build / run / test / shell / clean
├── phpunit.xml              # Config de PHPUnit
├── src/
│   ├── Character/
│   │   ├── Attributes.php               # Value Object (fuerza, destreza, estamina)
│   │   ├── Human.php                    # Mortal: implementa Combatant SIN heredar de Vampire
│   │   ├── Vampire.php                  # Clase abstracta base de todos los vampiros
│   │   └── Clan/
│   │       ├── Cappadocian.php          # Clan de la muerte
│   │       ├── Ventrue.php              # Clan dominador
│   │       └── Brujah.php               # Clan guerrero (override de calculateDamage)
│   ├── Contract/
│   │   ├── Mortal.php                   # Interfaz: puede estar vivo o muerto
│   │   ├── Combatant.php                # Interfaz: puede pelear (extiende Mortal)
│   │   └── Disciplined.php              # Interfaz: puede usar una disciplina
│   ├── Combat/
│   │   └── Duel.php                     # Orquestador del combate por turnos
│   ├── Dice/
│   │   ├── DiceRoller.php               # Interfaz: pool de d10 al estilo White Wolf
│   │   └── StandardDiceRoller.php       # Única clase que llama a mt_rand
│   └── Logger/
│       └── ConsoleLogger.php            # Salida formateada por consola
└── tests/
    ├── Support/
    │   └── FakeDiceRoller.php           # Dado falso para tests deterministas
    ├── AttributesTest.php
    ├── VampireCombatTest.php
    └── DuelTest.php
```

---

## Conceptos de OOP cubiertos

Cada punto incluye **dónde mirarlo** en el código para que puedas abrir el fichero y verlo en contexto.

### 1. Clases y objetos
Una **clase** es una plantilla; un **objeto** es una instancia concreta de esa plantilla.

```php
$lucien = new Cappadocian('Lucien', new Attributes(3, 2, 4), 20, $logger);
```
Ver `app.php`.

### 2. Constructores y promoción de propiedades
PHP 8 permite declarar las propiedades directamente en la firma del constructor:

```php
public function __construct(
    private readonly int $strength,
    private readonly int $dexterity,
    private readonly int $stamina,
) { ... }
```
Ver `src/Character/Attributes.php`.

### 3. Clases abstractas
`Vampire` está declarada como `abstract`: no puedes hacer `new Vampire(...)`. Sirve para definir comportamiento común y **obligar** a las subclases a implementar ciertos métodos (`getClanName`, `getBattleCry`).

Ver `src/Character/Vampire.php`.

### 4. Herencia
Cada clan extiende la clase base con `extends`:

```php
final class Cappadocian extends Vampire implements Disciplined { ... }
```
Ver cualquier fichero en `src/Character/Clan/`.

### 5. Interfaces
Una interfaz describe **qué** puede hacer un objeto, sin decir **cómo**. Desacoplan al código cliente de la implementación concreta.

- `Mortal` — puede estar vivo o muerto.
- `Combatant` — puede atacar y recibir daño. **Extiende** a `Mortal`: una interfaz puede heredar de otra.
- `Disciplined` — puede invocar una disciplina.

Ver `src/Contract/`.

### 6. Implementación de varias interfaces
`Cappadocian` hereda de `Vampire` (que ya implementa `Combatant`) y además implementa `Disciplined`. Una clase puede tener múltiples "roles".

### 7. Polimorfismo
`Duel` no sabe nada de clanes concretos, solo trabaja contra `Combatant`:

```php
public function __construct(
    private readonly Combatant $fighterA,
    private readonly Combatant $fighterB,
    ...
) { }
```
Cualquier criatura que implemente `Combatant` funciona sin tocar `Duel`. La mejor prueba es **`Human`**: no hereda de `Vampire`, es una clase completamente independiente, y aun así puede pelear contra cualquier vampiro porque cumple el mismo contrato. En `app.php` verás a Lucien (Cappadocio) enfrentándose a Sir Aldric (mortal) sin que `Duel` haya cambiado ni una línea. Ver `src/Character/Human.php` y `src/Combat/Duel.php`.

### 8. Override de métodos
`Brujah::calculateDamage()` redefine el método `protected` de la clase base y usa `parent::` para combinar el comportamiento original con el suyo propio. Ver `src/Character/Clan/Brujah.php`.

### 9. Visibilidades: public / protected / private

| Visibilidad | Quién accede                          | Ejemplo                                    |
|-------------|---------------------------------------|--------------------------------------------|
| `public`    | Todo el mundo                         | `Vampire::attack()`                        |
| `protected` | La clase y sus subclases              | `Vampire::$health`, `calculateDamage()`    |
| `private`   | Solo la clase donde está declarada    | `Vampire::$frenzied`, `enterFrenzy()`      |

Ver `src/Character/Vampire.php`. Fíjate en que `$frenzied` es privada pero se expone al exterior vía un **isser** (`isFrenzied`), no un getter directo, porque es un booleano.

### 10. Getters, setters e issers
Convención estándar:

- `getX()` — devuelve el valor de `X`.
- `setX($v)` — asigna `$v` a `X`.
- `isX()` — devuelve un `bool` asociado al estado `X`.

En este proyecto **evitamos** los setters siempre que podemos: la mayoría del estado se fija en el constructor (`readonly`), y los cambios se hacen mediante métodos con nombre semántico (`takeDamage`, `enterFrenzy`). Esto es una buena práctica: fuerza a que los objetos cambien de forma controlada.

### 11. Paso de mensajes
Los objetos se comunican llamándose métodos entre sí. El ejemplo claro:

```php
public function attack(Combatant $target): int {
    $damage = $this->calculateDamage();
    $target->takeDamage($damage);   // <-- paso de mensaje
    return $damage;
}
```
Ver `src/Character/Vampire.php`.

### 12. Inmutabilidad (`readonly`)
`Attributes` es un **value object**: una vez creado, sus valores no cambian. Si quieres unos atributos distintos, creas otro `Attributes`. Esto elimina clases enteras de bugs.

### 13. Inyección de dependencias
Las dependencias externas se pasan por constructor, no se crean dentro de la clase. En este proyecto hay dos ejemplos claros:

- **`ConsoleLogger`**: se pasa a `Vampire`, `Human` y `Duel`. En los tests se sustituye por una subclase anónima que no imprime nada.
- **`DiceRoller`** (ver siguiente sección): se pasa a las mismas clases. En los tests se sustituye por un `FakeDiceRoller` que siempre devuelve el mismo número de éxitos, haciendo los tests deterministas sin tocar `mt_srand`.

Las ventajas: cada clase tiene una única responsabilidad, las dependencias son explícitas (aparecen en la firma del constructor en lugar de estar escondidas en llamadas globales), y los tests son trivialmente reproducibles.

### 14. Interfaces vs implementaciones: el sistema de dados
Esta es probablemente la mejor demostración del proyecto de por qué merece la pena "programar contra una interfaz".

**El problema.** En una primera versión, las clases llamaban directamente a `mt_rand(...)` para calcular el daño. Eso tiene tres problemas:

1. `mt_rand` es una función global: es una dependencia oculta que no aparece en la firma del constructor.
2. Para hacer tests reproducibles había que llamar a `mt_srand($seed)` al inicio. Eso es un truco, no un diseño.
3. Los rangos eran números mágicos (`mt_rand(0, 2)`) sin relación con el juego real.

**La solución.** Creamos una interfaz `DiceRoller` con un único método:

```php
interface DiceRoller {
    public function rollPool(int $dice): int; // N d10, cuenta éxitos (>=6)
}
```

Y dos implementaciones:

- `StandardDiceRoller`: usa `mt_rand` de verdad. Es la **única** clase del proyecto que lo hace.
- `FakeDiceRoller` (en `tests/Support/`): devuelve siempre el mismo número fijo de éxitos, para tests deterministas.

Ahora las clases de negocio reciben un `DiceRoller` por constructor y llaman a `$this->dice->rollPool(...)`. **Ni saben ni les importa** si detrás hay aleatoriedad real o un valor fijo.

**Flavor real del juego.** `rollPool(N)` implementa el sistema clásico de *World of Darkness*: tiras N dados de 10 caras, cada uno ≥ 6 cuenta como un éxito, y el número de éxitos es el resultado. Así el daño ya no es un número mágico: es "tira un pool igual a (fuerza + estamina) y el daño son los éxitos que saques".

**Qué concepto OOP ilustra:**

- **Dependencia explícita**: si una clase necesita tirar dados, lo dice en su constructor.
- **Inversión de dependencias**: el código de negocio depende de la interfaz `DiceRoller`, no de `mt_rand` ni de una clase concreta.
- **Test doubles**: `FakeDiceRoller` es un ejemplo práctico de "fake" — una implementación alternativa solo para tests.
- **Single Responsibility**: toda la aleatoriedad del sistema vive en un único sitio (`StandardDiceRoller`), no desperdigada por 6 ficheros.

Ver `src/Dice/`, `tests/Support/FakeDiceRoller.php`, y cómo lo consumen `Vampire::calculateDamage()`, los clanes en `useDiscipline()`, y `Duel::shouldUseDiscipline()`.

### 15. Namespaces y PSR-4
`composer.json` declara:

```json
"autoload": { "psr-4": { "Vampire\\": "src/" } }
```

Esto significa que `Vampire\Character\Clan\Brujah` se carga automáticamente desde `src/Character/Clan/Brujah.php`. Nunca hace falta escribir `require` manual — Composer genera un autoloader.

### 16. `instanceof` con interfaces
`Duel` comprueba si el atacante implementa `Disciplined` antes de intentar usar la disciplina:

```php
if ($attacker instanceof Disciplined) {
    $attacker->useDiscipline($defender);
}
```
Esto es polimorfismo "defensivo": solo lo usamos cuando el contrato no es universal. Ver `src/Combat/Duel.php`.

---

## Principios de Clean Code aplicados

- **Nombres descriptivos**: `calculateDamage`, `enterFrenzy`, `shouldUseDiscipline`.
- **Single Responsibility**: `Duel` orquesta, `Vampire` modela, `ConsoleLogger` imprime.
- **Funciones pequeñas**: ninguna supera las ~20 líneas.
- **Tipado estricto**: `declare(strict_types=1)` y tipos en todos los parámetros y retornos.
- **Sin números mágicos**: constantes con nombre (`MAX_ROUNDS`, `DISCIPLINE_CHANCE_PERCENT`).
- **Inmutabilidad donde es natural**: `readonly` en atributos que no deberían cambiar.
- **Dependencias inyectadas**, no instanciadas dentro de la clase.

---

## Ejercicios propuestos para el alumno

1. **Nuevo clan**: crea `Tremere` (brujos) con una disciplina `Taumaturgia` que cause daño igual a `dexterity + stamina`. Debe seguir los mismos patrones que los clanes existentes.
2. **Nuevo atributo**: añade `willpower` a `Attributes` y haz que influya en la probabilidad de resistir una disciplina. Piensa dónde debería vivir la lógica de "resistir" — ¿en `Vampire`? ¿en `Duel`?
3. **Nueva interfaz**: crea `Healable` con un método `heal(int $amount)` e impleméntala en `Vampire`. ¿Debería estar en la interfaz `Combatant` o ser independiente? Justifícalo.
4. **Ghoul**: crea una clase `Ghoul` (un humano alimentado con sangre vampírica). Debe ser más fuerte que `Human` pero sin llegar a ser un `Vampire`. Decide si hereda de `Human`, si duplica código, o si extraes una clase base común. Justifica tu decisión.
5. **Desacoplar `Duel` de `Vampire`**: ahora `Duel::shoutBattleCry()` hace `instanceof Vampire`. Si creas un `Ghoul` (ejercicio 4) que también quiere gritar antes del combate, no podrá porque no hereda de `Vampire`. Crea una interfaz pequeña `HasBattleCry` con `getBattleCry(): string`, haz que `Vampire` la implemente y cambia `Duel` para comprobar contra la nueva interfaz. Explica por qué este refactor solo tiene sentido *cuando* aparece el segundo tipo de criatura (YAGNI).

---

## Referencias rápidas

- Clase base abstracta: `src/Character/Vampire.php`
- Override de método: `src/Character/Clan/Brujah.php` (método `calculateDamage`)
- Interface que extiende otra: `src/Contract/Combatant.php`
- Value Object inmutable: `src/Character/Attributes.php`
- Polimorfismo vía interfaz: `src/Combat/Duel.php`
- Entrypoint: `app.php`
