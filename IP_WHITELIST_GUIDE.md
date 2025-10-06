# MongoDB Atlas IP Whitelist Configuration

## Your Hosted Server IP
**VPC IP:** 112.134.128.35
**Provider:** SLT (Sri Lanka Telecom)

## Steps to Fix MongoDB Atlas Connection

### 1. **Add IP to MongoDB Atlas Whitelist**

1. Go to [MongoDB Atlas Console](https://cloud.mongodb.com)
2. Select your project: "MealKits-Cluster"
3. Navigate to **Network Access** in the left sidebar
4. Click **"+ ADD IP ADDRESS"**
5. Add these IPs:
   - `112.134.128.35/32` (Your specific server IP)
   - `0.0.0.0/0` (Allow from anywhere - for testing only!)

### 2. **Current Whitelist Status Check**
To verify your current whitelist:
- Login to MongoDB Atlas
- Go to Network Access
- Check if `112.134.128.35` is listed
- If not, add it immediately

### 3. **Connection String for Your Server**
```
mongodb+srv://mouricelasaana_db_user:5K9bpFvaChQjkmQz@mealkits-cluster.lz1bmec.mongodb.net/meal_kits_db?retryWrites=true&w=majority&appName=MealKits-Cluster&ssl=true&authSource=admin&serverSelectionTimeoutMS=30000&connectTimeoutMS=30000
```

### 4. **Environment Variables for Production**
Set these in your hosting platform:
```env
MONGODB_CONNECTION=mongodb+srv://mouricelasaana_db_user:5K9bpFvaChQjkmQz@mealkits-cluster.lz1bmec.mongodb.net/meal_kits_db?retryWrites=true&w=majority&appName=MealKits-Cluster&ssl=true&authSource=admin&serverSelectionTimeoutMS=30000&connectTimeoutMS=30000
MONGODB_DATABASE=meal_kits_db
MONGODB_SSL=true
MONGODB_CONNECT_TIMEOUT=30000
MONGODB_SOCKET_TIMEOUT=30000
MONGODB_SERVER_SELECTION_TIMEOUT=30000
```

### 5. **Test the Connection**
After deployment, visit: `https://yourdomain.com/mongo-debug`

This will show you:
- ✅ If MongoDB extension is installed
- ✅ If environment variables are set
- ✅ If connection is successful
- ❌ Exact error messages if it fails

### 6. **Common Issues with IP 112.134.128.35**

**If still not working after whitelisting:**

1. **Check if your hosting provider uses multiple IPs:**
   - Some providers rotate IPs
   - Contact your host for IP range

2. **Try temporary "Allow from Anywhere":**
   - Add `0.0.0.0/0` to whitelist (TEMPORARY!)
   - If it works, it's definitely an IP issue

3. **Verify the IP from your server:**
   ```bash
   curl ifconfig.me
   ```

### 7. **Alternative: Use MongoDB Connection Pooling**
For hosted environments, add these options:
```env
MONGODB_MAX_POOL_SIZE=5
MONGODB_MIN_POOL_SIZE=1
MONGODB_RETRY_WRITES=true
```

## Quick Fix Commands

Run these on your hosted server:
```bash
# Check current IP
curl ifconfig.me

# Test MongoDB connection
php artisan mongo:test

# Clear config cache
php artisan config:clear
```