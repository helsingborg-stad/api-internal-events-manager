# API Internal Events Manager

> Working name. The final name is decided before production.

WordPress plugin that creates an API for internal offerings such as courses,
workshops and bookable activities for schools. It is built like
[api-event-manager](https://github.com/helsingborg-stad/api-event-manager) and
runs on a Municipio site.

## Data model

Post type `offering`, available at `/wp-json/wp/v2/offerings`.

Everything that should be filterable is a taxonomy, since the WordPress REST API
filters on taxonomies out of the box, e.g. `/wp/v2/offerings?school-form=12&subject=4`.

| Taxonomy        | Purpose                                      |
| --------------- | -------------------------------------------- |
| `offering-type` | Upcoming dates or on demand                  |
| `school-form`   | Preschool, F-3, 4-6, 7-9, upper secondary …  |
| `participants`  | With or without students                     |
| `staff-role`    | Teachers, school leaders, student health …   |
| `subject`       | School subjects                              |
| `label`         | E.g. digital, limited number of seats        |
| `organization`  | Organizers                                   |

The remaining data are ACF fields, returned under `acf` in the REST response
(add `acf_format=standard` for formatted dates and term objects):

- **Presentation:** `images`, `video`, `externalUrl`
- **Place:** `attendanceMode`, `locationType`, `locationName`, `locationAddress`, `onlineUrl`
- **Time:** `occasions` (date, start, end, note), `availabilityText`, `availableFrom`, `availableUntil`, `bookingPeriod`
- **Registration:** `registrationDeadlines`, `registrationMethod`, `registrationUrl`, `registrationEmail`, `registrationInfo`
- **Price:** `isFree`, `prices` (label, price, unit), `priceInfo`

Field groups live in `source/php/AcfFields/` and are loaded with
[acf-export-manager](https://github.com/helsingborg-stad/acf-export-manager).

## Development

```sh
composer install
composer test
composer php:lint
```

Translations:

```sh
composer make-pot && composer update-po && composer make-mo
```

### Test data

Seeds the pilot examples on a local site (replaces earlier seeded posts):

```sh
wp eval-file wp-content/plugins/api-internal-events-manager/scripts/seed-test-data.php --url=localhost:8080/pc/
```

## License

MIT
