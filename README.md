### Struktura Projekta

```text
├── docker/                 
├── public/ 
│   └── index.php  
├── src/                    
│   ├── Database/           
│   ├── Domain/             
│   ├── Repository/         
│   ├── Service/            
│   ├── Validation/         
│   ├── Http/  
│   └── Container/  
├── tests/                  
├── container-bindings.php  
├── docker-compose.yaml     
└── composer.json           
```

### Objašnjenje

- **Container/** - Sadrži implementaciju Dependency Injection kontejnera po PSR 11 specifikaciji. 
- **container-bindings.php** - Konfiguracioni fajl u kojem se definišu pravila kako kontejner treba da kreira objekte i povezuje interfejse sa njihovim konkretnim implementacijama. Ovo je ključno za primenu dependency inversion principa, jer omogućava lako menjanje implementacija bez uticaja na delove koda koji zavise od interfejsa.
- **index.php** - Ulazna tačka aplikacije koja prima HTTP zahtev, inicijalizuje kontejner i poziva servis za regitraciju korisnika.
- **Database/** - Definiše kako aplikacija komunicira sa bazom podataka preko `DatabaseInterface`. Ovo omogućava da se DBMS promeni bez menjanja ostatka aplikacije. Takođe sadrži QueryBuilder koji omogućava preglednije kreiranje upita, korišćenje SQL izraza i zaštitu od SQL injection-a.
- **Repository/** - Implementira Repository pattern.
- **Service/** - Poslovna logika.
- **Http/** - Sadrži `Request` i `Response` klase.
- **Validation/** - Validator klasa služi kao orkestrator procesa validacije podataka. Validator tokom validacije prima niz Rule klasa. Kada se pozove metoda validate(), Validator prolazi kroz definisana pravila za svaki atribut, prosleđuje im relevantne podatke, i kada neko pravilo vrati false, skladišti poruku o grešci kako bi na kraju mogao da vrati sve greške.
- **tests/** - Sadrži unit testove. Zahvaljujući upotrebi DI i interfejsa u celom projektu, testovi mogu lako koristiti "mock" objekte za zavisnosti.

### Uputstvo za pokretanje

Za rad na projektu neophodno je imati instaliran Docker i Docker Compose.

**Podizanje:**
    ```bash
    docker compose up -d
    ```

**Instalacija zavisnosti:**
    ```bash
    docker compose run --rm php composer install
    ```

**Pokretanje testova:**
    ```bash
    docker compose run --rm php ./vendor/bin/phpunit tests
    ```
### Upotreba

    curl -X POST http://localhost:8081/index.php \
    -d "email=test@example.com&password=password123&password2=password123"

