# 🌐 HPMS - Local Network Access Guide

## 📱 Access from Any Device

Your HPMS application is now accessible on your local network!

### 🔗 Access URL
```
http://192.168.1.40:8000
```

---

## 🚀 How to Start

### Option 1: Quick Start (Recommended)
1. Double-click `START_NETWORK.bat`
2. Wait for both servers to start
3. Access from any device on the network

### Option 2: Manual Start
Open two terminals:

**Terminal 1 - Laravel:**
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

**Terminal 2 - Vite:**
```bash
npm run dev
```

---

## 📱 Access from Different Devices

### From Windows/Mac/Linux Computer:
- Open browser: `http://192.168.1.40:8000`

### From iPhone/iPad:
- Open Safari/Chrome: `http://192.168.1.40:8000`

### From Android Phone/Tablet:
- Open Chrome/Browser: `http://192.168.1.40:8000`

---

## 🔒 Firewall Settings

If you can't access from other devices, ensure:

### Windows Firewall:
1. Open "Windows Defender Firewall"
2. Click "Allow an app through firewall"
3. Allow PHP and Node.js through private networks

### Quick Firewall Rule (Run as Administrator):
```powershell
netsh advfirewall firewall add rule name="Laravel Dev Server" dir=in action=allow protocol=TCP localport=8000
netsh advfirewall firewall add rule name="Vite Dev Server" dir=in action=allow protocol=TCP localport=5173
```

---

## ⚠️ Important Notes

1. **Same Network Required**: All devices must be on the same WiFi/network
2. **IP Address**: Your IP is `192.168.1.40` - if it changes, update:
   - `.env` file (`APP_URL`)
   - `vite.config.js` (HMR host)
   - `START_NETWORK.bat`

3. **Check Your IP**: Run in terminal:
   ```powershell
   ipconfig | Select-String "IPv4"
   ```

---

## 🔧 Troubleshooting

### Can't connect from other devices?
1. ✅ Check both devices are on same network
2. ✅ Verify firewall allows ports 8000 & 5173
3. ✅ Confirm IP address hasn't changed
4. ✅ Try accessing from host computer first: `http://192.168.1.40:8000`

### Page loads but no styling?
- Ensure Vite server is running (`npm run dev`)
- Check browser console for errors

### "Connection refused" error?
- Confirm Laravel server is running
- Check port 8000 isn't used by another app

---

## 📊 Network Status

- **Backend**: http://192.168.1.40:8000 (Laravel)
- **Frontend Assets**: http://192.168.1.40:5173 (Vite HMR)
- **Database**: Local (SQLite/MySQL - not exposed)

---

## 🛑 How to Stop

1. Close all terminal windows, OR
2. Press `Ctrl + C` in each terminal

---

## 🔄 If Your IP Changes

1. Find new IP: `ipconfig | Select-String "IPv4"`
2. Update `.env`: Change `APP_URL`
3. Update `vite.config.js`: Change `hmr.host`
4. Restart servers

---

Happy Testing! 🎉
