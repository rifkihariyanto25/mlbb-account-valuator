# MLBB Account Valuator

A Mobile Legends account price prediction system using a Random Forest model with a score of **R² 0.92**, integrated into a Laravel web application for real-time price estimates based on rank, skin collection, and play statistics.

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![Python](https://img.shields.io/badge/Python-3.x-3776AB?logo=python&logoColor=white)
![Scikit-learn](https://img.shields.io/badge/Scikit--learn-Random%20Forest-F7931E?logo=scikitlearn&logoColor=white)
![R2 Score](https://img.shields.io/badge/R%C2%B2%20Score-0.92-27ae60)

**Live Demo:** Not available yet. Run it locally with the installation guide below.

---

## Screenshot

> Not added yet.

---

## Features

- Catalog of available Mobile Legends accounts with filters and a detail view
- Add-account form with rank, highest rank, win rate, total matches, hero, and skin inputs
- Mobile Legends hero list with pagination and search by name
- Hero detail page with the hero's skin collection
- Real-time account price prediction based on machine learning (Random Forest, R² 0.92)
- Complete REST API for CRUD operations on account data
- Automatic feature score calculation through `ScoreHelper` before data is sent to the Python model

---

## Machine Learning

The model was trained on **1,500 account records** collected by web scraping a Mobile Legends account marketplace.

| Detail               | Value                         |
| -------------------- | ----------------------------- |
| Algorithm            | Random Forest Regressor       |
| R² Score (test set)  | **0.92**                      |
| Training data size   | 1,500 rows                    |
| Framework            | scikit-learn + pandas + NumPy |

**Prediction input features:**

| Feature       | Description                                |
| ------------- | ------------------------------------------ |
| `rank`        | Current rank (Warrior to Mythical Glory)   |
| `koleksi`     | Skin collection level (optional)           |
| `jumlah_skin` | Total number of skins owned                |
| `winrate`     | Win rate in the range 0 to 100             |
| `total_match` | Total matches played                       |

Derived scores are calculated automatically by `app/Helpers/ScoreHelper.php` before being sent to the Python script.

**Model files are stored in the `machinelearning/` folder:**

```
machinelearning/
  rf_model.pkl           Trained Random Forest model
  encoders.pkl           Encoders for categorical features
  model_metadata.json    List of features, ranks, and collection levels
  predict_v2.py          Prediction script (JSON input/output)
  train_model_v2.py      Model retraining script
  final_1500_cleaned.csv Training dataset
```

Laravel calls `predict_v2.py` through the `POST /prediction/predict` endpoint.

---

## Technologies

- **Backend:** PHP 8.2+, Laravel 12, Laravel Eloquent
- **Frontend:** Blade, Tailwind CSS 4, Vite
- **Machine Learning:** Python 3, scikit-learn, pandas, NumPy
- **Database:** MySQL / SQLite

---

## Requirements

Make sure your machine has:

- PHP 8.2+ with Composer
- Node.js and npm
- Python 3, callable through the `python` command
- A database configured in `.env`

---

## Installation

1. Clone the repository and enter the project folder:

    ```bash
    git clone https://github.com/rifkihariyanto25/mlbb-account-valuator.git
    cd mlbb-account-valuator
    ```

2. Install the PHP dependencies:

    ```bash
    composer install
    ```

3. Create the environment file and generate the application key:

    ```bash
    # Windows
    copy .env.example .env

    # macOS / Linux
    cp .env.example .env

    php artisan key:generate
    ```

4. Set the database connection in `.env`, then run the migrations:

    ```bash
    php artisan migrate
    ```

5. Install the frontend dependencies and build the assets:

    ```bash
    npm install
    npm run build
    ```

6. Run the application:

    ```bash
    php artisan serve
    ```

    Open `http://127.0.0.1:8000` in a browser.

---

## Development

Run the Laravel server, queue listener, log viewer, and Vite together:

```bash
composer run dev
```

Or run Vite separately:

```bash
npm run dev
```

---

## Web Routes

| Method | URL                         | Description                               |
| ------ | --------------------------- | ----------------------------------- |
| GET    | `/`                         | Account catalog home page                 |
| GET    | `/accounts`                 | Account list                              |
| GET    | `/accounts/create`          | Add-account form                          |
| POST   | `/accounts`                 | Save a new account                        |
| GET    | `/heroes`                   | Hero list                                 |
| GET    | `/heroes/search?search=...` | Search heroes by name                     |
| GET    | `/heroes/{id}`              | Hero and skin details                     |
| GET    | `/prediction`               | Price prediction form                     |
| POST   | `/prediction/predict`       | Generate a price prediction               |
| GET    | `/prediction/options`       | Rank and collection options from metadata |

## REST API

All API endpoints use the `/api` prefix.

| Method | URL                  | Description          |
| ------ | -------------------- | ---------------- |
| GET    | `/api/test`          | Check the API status |
| GET    | `/api/accounts`      | Get all accounts     |
| POST   | `/api/accounts`      | Create an account    |
| GET    | `/api/accounts/{id}` | Get one account      |
| PUT    | `/api/accounts/{id}` | Update an account    |
| DELETE | `/api/accounts/{id}` | Delete an account    |

---

## Folder Structure

```
app/
  Helpers/                  ScoreHelper and ImageHelper
  Http/Controllers/         Account, hero, and prediction controllers
  Models/                   Account, Hero, Skin, and User models
database/migrations/        Database table structure
machinelearning/            Dataset, .pkl model, encoders, Python scripts
resources/views/            Blade templates
resources/css/              Application stylesheet
resources/js/               Vite entry point
routes/web.php              Web page routes
routes/api.php              REST API routes
```

---

## Notes

- Price predictions are estimates based on the available model and dataset, not guaranteed transaction prices.
- Fallback rank data is available on the prediction page if `storage/app/data/mlbb_ranks.json` does not exist.
- Do not commit the `.env` file or any credentials to the repository.

---

## License

[MIT License](LICENSE). Copyright (c) 2025 Rifki Aditya Hariyanto. Keep this copyright notice when you copy or reuse the code.
