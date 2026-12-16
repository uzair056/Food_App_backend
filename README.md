# Wah Cantt / Local Food Delivery App
Laravel (Backend API) + ReactJS (Frontend)

---

## Auth Module - Login / Signup / Logout

### Database - 5 Tables

1. `users` - customer, driver, restaurant_owner, staff
2. `refresh_tokens` - hashed refresh token, 30 din expiry
3. `password_reset_tokens` - forgot password
4. `jobs` - OTP / SMS queue
5. `failed_jobs` - fail hone wale jobs

> `otps` table nahi hai - OTP Cache me hai (5 min valid, 60 sec cooldown, max 5 attempts)
> `sessions` table nahi hai - API stateless hai

### Models - 5 Models

1. `User` - `users`
2. `RefreshToken` - `refresh_tokens`
3. `PasswordResetToken` - `password_reset_tokens`
4. `Job` - `jobs`
5. `FailedJob` - `failed_jobs`

### Repositories - 3

1. `UserRepository`
2. `RefreshTokenRepository`
3. `PasswordResetTokenRepository`

### Services - 5

1. `TokenService` - Access + Refresh issue, rotation
2. `OtpService` - OTP generate / verify
3. `AuthService` - register, login, logout-all
4. `GoogleAuthService` - Google login
5. `PasswordResetService` - forgot / reset password

### Controllers - 5

1. `AuthController`
2. `OtpController`
3. `SocialAuthController`
4. `TokenController`
5. `PasswordResetController`

### Token System

- **Access Token:** JWT, 15 min, har request pe jayega, DB me nahi
- **Refresh Token:** 30 din, DB me hash me, rotation ke saath
- **Google Login:** Google ID Token (verify only) -> Access + Refresh issue
- **Logout:** Logout-All - saare refresh tokens delete
- **Cleanup:** `console.php` me daily schedule - expired tokens auto-delete

---

### APIs

#### 1. POST /api/auth/register
**Kaam:** Naya user signup karwata hai
**Accept karta hai:** name, phone, email, password
    {
      "name": "【entity-Ahmed Ali¦canonical_name=Ahmed Ali】",
      "phone": "03001234567",
      "email": "ahmed@test.com",
      "password": "12345678"
    }

#### 2. POST /api/auth/login
**Kaam:** Phone + password se login, Access + Refresh token deta hai
**Accept karta hai:** phone, password
    {
      "phone": "03001234567",
      "password": "12345678"
    }

#### 3. POST /api/auth/google
**Kaam:** Google ID Token verify kar ke login / auto-register karta hai
**Accept karta hai:** id_token
    {
      "id_token": "google-se-mila-token"
    }

#### 4. POST /api/auth/refresh
**Kaam:** Access expire hone pe Refresh se naya Access + Refresh pair deta hai
**Accept karta hai:** refresh_token
    {
      "refresh_token": "refresh-token"
    }

#### 5. POST /api/auth/send-otp
**Kaam:** Phone pe OTP bhejta hai
**Accept karta hai:** phone
    {
      "phone": "03001234567"
    }

#### 6. POST /api/auth/verify-otp
**Kaam:** OTP verify karta hai, max 5 ghalat tries
**Accept karta hai:** phone, otp
    {
      "phone": "03001234567",
      "otp": "123456"
    }

#### 7. POST /api/auth/forgot-password
**Kaam:** Email pe password reset token bhejta hai
**Accept karta hai:** email
    {
      "email": "ahmed@test.com"
    }

#### 8. POST /api/auth/reset-password
**Kaam:** Token verify kar ke naya password set karta hai
**Accept karta hai:** email, token, password, password_confirmation
    {
      "email": "ahmed@test.com",
      "token": "reset-token",
      "password": "newpassword123",
      "password_confirmation": "newpassword123"
    }

#### 9. GET /api/auth/me
**Kaam:** Login user ki details deta hai
**Accept karta hai:** Koi body nahi, Header me Access Token chahiye
    Authorization: Bearer <access_token>

#### 10. POST /api/auth/logout
**Kaam:** Saari devices se logout, saare refresh tokens delete karta hai
**Accept karta hai:** Koi body nahi, Header me Access Token chahiye
    Authorization: Bearer <access_token>