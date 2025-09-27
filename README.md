PaymentGateway

A Laravel 10-based project demonstrating multiple payment gateway integrations including PayPal, Stripe, Razorpay, and Cash App. This project provides a simple checkout page with multiple payment options and sandbox/testing support.

Features

Stripe Checkout – Simple form-based payment integration.

PayPal Sandbox – Redirect-to-approval flow with sandbox support.

Razorpay – Integration with Razorpay Orders API.

Cash App (via Square) – Payment flow using Cash App API.

Fully responsive checkout page with success and error notifications.

Separate controllers for each payment gateway.

Environment configuration with .env file for API keys.

Requirements

PHP 8.1+

Composer

Laravel 10

Node.js & npm (for asset compilation)

MySQL or other supported database

Installation

Clone the repository:

git clone https://github.com/RohitChavan10/PaymentGateways.git
cd PaymentGateways


Install PHP dependencies:

composer install


Install Node.js dependencies:

npm install
npm run dev


Copy .env.example to .env:

cp .env.example .env


Set up your environment variables in .env:

APP_NAME=PaymentGateway
APP_URL=http://localhost

PAYPAL_CLIENT_ID=your_sandbox_client_id
PAYPAL_SECRET=your_sandbox_secret
PAYPAL_MODE=sandbox

STRIPE_KEY=your_stripe_key
STRIPE_SECRET=your_stripe_secret

RAZORPAY_KEY=your_razorpay_key
RAZORPAY_SECRET=your_razorpay_secret


Generate application key:

php artisan key:generate


Run database migrations:

php artisan migrate

Running the Project

Start the local development server:

php artisan serve


Visit http://127.0.0.1:8000
 to access the checkout page.

Usage

Enter an amount in the checkout form.

Choose a payment gateway: Stripe, PayPal, Razorpay, or Cash App.

Follow the respective payment flow:

Stripe – Form submission redirects to success page.

PayPal – Redirects to PayPal sandbox for approval.

Razorpay – Opens Razorpay checkout popup.

Cash App – Opens payment page in a new tab.

Success and error notifications will be displayed on the page.
