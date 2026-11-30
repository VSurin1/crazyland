# Project Structure

## Laravel API

Group backend features into domain modules named in singular PascalCase, such as `Article`. Create directories as needed.

```text
app/backend/
  app/
    Domains/<Domain>/
      Events/                Domain events
      Exceptions/            Domain exceptions
      Listeners/             Domain event listeners
      Models/                Eloquent models for the domain
      Services/              Domain logic and data operations
    Models/                  Application-level Eloquent models, such as User
    Http/
      Controllers/<Domain>/  Handle requests and build responses
      Requests/<Domain>/     Validate and authorize requests
      Resources/<Domain>/    Transform data into JSON
  routes/api.php             Register API routes
  database/
    migrations/
    factories/
    seeders/
  tests/
    Feature/
    Unit/
```

- Each domain owns its business rules and write operations. Other modules call its services or react to its events. If a module defines listeners, register them explicitly or configure Laravel to discover their directory.
- Register domain API routes in `routes/api.php`. Store controllers, Form Requests, and API Resources in their respective `app/Http/` directories, grouped by domain. Use a Form Request when a route needs input validation or a request-specific authorization check. The controller passes any validated input to a service and uses an API Resource to build the response.
- Use services directly for reads and writes without an Actions layer. Inject services through the controller constructor. Services return data or models, enforce domain rules, and manage transactions for related changes.
- Keep application-level Eloquent models in `app/Models/`. Use the existing `App\Models\User` model for authentication and user relationships.
- Keep domain-owned Eloquent models in `app/Domains/<Domain>/Models/`. A model stays with its owning domain when other modules also need its data. Those modules access the data through the owning domain's services.
- Models define relationships, casts, and mass-assignable fields.
- Keep migrations, factories, and seeders in Laravel's standard `database/` directories.

### Localization

Use Laravel’s `__()` helper with named translation keys for user-facing strings in backend code, including validation messages, notifications, and Filament labels. Store translations by feature in `app/backend/lang/<locale>/<feature>.php`. When adding or changing a key, update both the Ukrainian (`uk`) and English (`en`) translations and use placeholders for values inserted at runtime.

### Database normalization

When designing or changing the relational database schema, ensure that affected tables satisfy at least fourth normal form (4NF), including the requirements of 1NF, 2NF, and 3NF.

## Vue Frontend

Group files by purpose. The home page illustrates the intended structure below. Create directories as needed.

```text
app/frontend/src/
  main.js                       Entry point that mounts the app
  App.vue                       Root component
  pages/                        Pages
    HomePage/
      HomePage.vue              Assembles the home page sections
      HomePage.css              Home page styles
  layouts/                      Shared page layouts
    MainLayout/
      MainLayout.vue            Header, footer, and a slot for page content
      MainLayout.css            Page layout styles
  components/                   Sections and composite components
    HomeHeader/
      HomeHeader.vue
      HomeHeader.css
    HomeFooter/
      HomeFooter.vue
      HomeFooter.css
    HomeHero/
      HomeHero.vue              Promotional offers section
      HomeHero.css
    ActivitiesSection/
      ActivitiesSection.vue     List of activities
      ActivitiesSection.css
    ActivityCard/
      ActivityCard.vue          Activity card
      ActivityCard.css
    ui/                         Reusable UI elements
      UiDialog/
        UiDialog.vue            Shared dialog with a content slot
        UiDialog.css
  composables/                  Reusable reactive logic
    useHorizontalDrag.js        Horizontal carousel dragging
  content/                      Static content
    homeContent.js              Home page activities and links
    promotionContent.js         Promotion terms
  assets/                       Images, fonts, and other assets
    catalog/                    Catalog card images
    footer/                     Footer logos
    promotions/                 Promotional offer images
    roboto-condensed-cyrillic.woff2
  styles/
    base.css                    Fonts, CSS variables, and base document styles
    shared.css                  Classes shared by multiple components
  api/                          Requests to Laravel as needed
    userApi.js                  Example client for GET /api/user
```

- A page assembles the screen from components and coordinates data loading, state, and user actions. Extract repeated blocks and self-contained sections into `.vue` components. Keep simple markup specific to a page in the page itself.
- A layout defines the shared page structure and accepts page content through a slot. Put buttons, inputs, dialogs, and other basic UI elements in `components/ui/`. Put sections and components with domain logic in `components/`.
- Pass data into components through props, notify parents of actions through events, and pass markup through slots. Keep state in the component that needs it or in the nearest common parent when multiple components share it.
- Keep local styles for a component, page, or layout in a separate `.css` file with the same base name, next to the `.vue` file in the component directory. For example, in `HomeHero/HomeHero.vue`, include the adjacent `HomeHero.css` with `<style scoped src="./HomeHero.css"></style>`. For components without local styles, a `.vue` file is sufficient.
- Import shared styles in `main.js`, starting with `styles/base.css` and then `styles/shared.css`.
- Place Laravel API calls in `app/frontend/src/api/` and use relative paths such as `/api/...`. Extract reusable reactive logic, such as loading a filtered list, into `composables/` as needed.
- After changing frontend code, verify the build by running `make build` from the project root.

## Docker

`server/` contains the Docker Compose, Nginx, and PHP-FPM configuration. Nginx routes `/api/...` requests to Laravel and frontend requests to Vite.

Check the root [Makefile](Makefile) before running a command. If a target already exists, run it from the project root with `make <target>`, such as `make migrate` for migrations or `make build` to build the Vue app. Run other Artisan commands from `server/` with `docker compose exec app php artisan`.
