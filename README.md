# Yasmina Property Insurance Portal
GitHub Repository: https://github.com/tala2braheem01/yasmina-portal
## About the Project

This project is a small web application built for a real estate agency to help its agents manage property insurance policies.

It connects to the Yasmina Property Insurance API, allowing agents to compare insurance prices from different providers, issue policies, and follow up on their status and payments.

The application also includes a manager role, which gives the manager access to all agents' policies and an agency performance report.

## Technologies Used

The project was built using:

- **Laravel** – Backend and REST API.
- **Vue 3** – Frontend.
- **MySQL** – Database.
- **Laravel Sanctum** – User authentication.
- **Axios** – Sending requests from Vue to Laravel.
- **Vite** – Building frontend assets.
- **Yasmina API** – Getting insurance prices and managing policies.

## Main Features

The application includes the following features:

- Login for agents and managers.
- Comparing property insurance prices from Walaa, Medgulf, and Takaful Al Rajhi.
- Looking up property addresses using a short address code.
- Creating and issuing insurance policies.
- Redirecting customers to the Yasmina payment page.
- Viewing policy details and checking their latest status.
- Searching and filtering policies.
- Allowing agents to view only their own policies.
- Giving managers access to all agency policies.
- An agency report showing policy counts and paid policy totals.
- Support for both Arabic and English.

## Requirements

Before running the project, make sure you have:

- PHP 8.2 or later.
- Composer.
- Node.js and npm.
- MySQL.
- Yasmina staging API credentials.

## Installation

Follow these steps to run the project locally.

**1. Clone the repository**

```bash
git clone  https://github.com/tala2braheem01/yasmina-portal
cd yasmina-portal
```

**2. Install the dependencies**

```bash
composer install
npm install
```

**3. Create your environment file**

```bash
cp .env.example .env
```

Update the `.env` file with your database connection details and Yasmina API credentials.

**4. Generate the application key and prepare the database**

```bash
php artisan key:generate
php artisan migrate --seed
```

**5. Build the frontend**

```bash
npm run build
```

## Running the Application

Start the Laravel development server:

```bash
php artisan serve
```

Then open the application in your browser:

`http://127.0.0.1:8000`

## Demo Accounts

The database seeder creates three accounts that can be used to test the application:

| Role  | Name | Email | Password |

| Agent | Tala | `tala@example.com` | `password123` |
| Agent | Sara | `sara@example.com` | `password123` |
| Manager | Ahmad | `ahmad@example.com` | `password123` |

You can use these accounts to test the application with both agent and manager permissions.


## API Endpoints

The frontend communicates with the Laravel backend through its own REST API. Laravel handles all communication with the Yasmina API, so the frontend does not call Yasmina directly.

### Authentication

| Method | Endpoint               | Description |

| POST  | `/api/signin`           | Sign in to the application |

| POST  | `/api/logout`           | Sign out of the application |

### Addresses and Prices

| Method | Endpoint                | Description |

| GET    | `/api/addresses/lookup` | Find an address using its short code |
| POST   | `/api/prices/compare`   | Compare insurance prices from different insurers |
-- bonus
| POST | `/api/policies/{policy}/documents` | Upload a supporting document for a policy |

### Policies

| Method | Endpoint                       | Description |

| POST | `/api/policies`                  | Create a new insurance policy |
| GET | `/api/policies`                   | Get the list of policies |
| GET | `/api/policies/{policy}`          | View the details of a policy |
| POST | `/api/policies/{policy}/refresh` | Get the latest policy information from Yasmina |

### Agency Report

| Method | Endpoint | Description |

| GET   | `/api/agency-report`   | View the agency report (managers only) |

**Authentication:** All endpoints require a signed-in user, except `POST /api/signin`.

## Testing

I added Laravel feature tests to check the main parts of the application and make sure they work as expected.

The tests cover:

- Reusing the Yasmina access token instead of requesting a new one every time.
- Returning insurance prices from cheapest to most expensive.
- Creating a policy and saving its information in the database.
- Handling validation errors returned by Yasmina.
- Handling Yasmina server errors.
- Preventing users who are not signed in from accessing policy endpoints.
- Checking that agents and managers have the correct permissions.
- Restricting the agency report to managers.

To run the tests:

```bash
php artisan test
```

The latest test run completed successfully with **10 tests passed and 27 assertions**.

## Some Implementation Decisions

- I used **Laravel Sanctum** for login and authentication.
- I put all Yasmina API calls in one class called `YasminaClient` to keep the code organized.
- I saved the Yasmina token in the cache so the application can reuse it.
- If the Yasmina token expires, the application gets a new one and tries the request again.
- I used Axios to connect the Vue frontend with the Laravel backend.
- The user's name, logout button, and menu are available on all pages.
- Managers can see all agents and their policies. They are not limited to specific agents.

## Future Improvements

There are a few things I would like to improve if I had more time:

- Add more automated tests to cover the remaining API scenarios and edge cases.
- Improve error handling to make the application more reliable.
- Make some UI improvements to provide a better user experience.
- Add a light/dark mode switch.
- Explore using AI to improve translations and add an AI-powered support assistant to help users with common questions. 
- Agent/ Manager can dثlete policy

## Tools and Resources

During development, I used:

- Laravel and Vue documentation.
- Visual Studio Code.
- ChatGPT to help understand concepts, review code, troubleshoot issues and for the translation.js .

## Time Spent

Approximately: 16 hour

## Demo Videos
[All Videos](https://drive.google.com/drive/folders/1scZs6CkDPPkwXoMyPt20kJP0tsqz6GhC?usp=drive_link)
## Demo Videos

1. **Agent – English Version**
  ([[Watch Video]](https://drive.google.com/file/d/1BM_XePGnsyx_Mi4S1QZwZcEUvRlB1k6B/view?usp=drive_link))

2. **Manager – Arabic Version**
   [Watch Video](https://drive.google.com/file/d/1xRcvbkj7edCafsUEoe8UO0AvCtjYWGEr/view?usp=drive_link)

3. **Responsive Design**
    [Watch Video](https://drive.google.com/file/d/1JLemN95YPs2AlJs72FL8B3IznJ6a4uAJ/view?usp=drive_link)

4. **Validation**
   [Watch Video](https://drive.google.com/file/d/1CbmDH6dKmEkAHKzRqJAxF5LvdeZ-myWh/view?usp=drive_link)

5. **Bonus- Upload Document**
   [Watch Video][(https://drive.google.com/file/d/1CbmDH6dKmEkAHKzRqJAxF5LvdeZ-myWh/view?usp=drive_link)](https://drive.google.com/file/d/15nmJftT-dIA7fkdXj5UD0fUvheQ2a3vJ/view?usp=drive_link)