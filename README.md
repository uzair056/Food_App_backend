# Wah Cantt / Local Food Delivery App
Laravel (Backend API) 

---

## Auth Module - Login / Signup / Logout

 Database - 5 Tables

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

### Token System

- **Access Token:** JWT, 15 min, har request pe jayega, DB me nahi
- **Refresh Token:** 30 din, DB me hash me, rotation ke saath
Google Login: Google ID Token (verify only) → Access + Refresh issue
- **Logout:** Logout-All - saare refresh tokens revoke

### Testing Done

Tinker se 5 models test kiye - sab me data gaya, phir delete kar diya.

---

## Next

- Repositories
- Services
- Controllers + Routes