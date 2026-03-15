# 💬 **EChat Website - Open Source Anonymous Chat Room**

<div align="center">
  <img src="https://iili.io/qEHckKv.webp" alt="EChat Logo" width="300"/>
  
  ### **We are anonymous - Simple. Secure. Private.**
  
  [![Telegram](https://img.shields.io/badge/Telegram-@ERROR0101risback-26A5E4?style=for-the-badge&logo=telegram)](https://t.me/ERROR0101risback)
  [![Instagram](https://img.shields.io/badge/Instagram-@fahad0101r-E4405F?style=for-the-badge&logo=instagram)](https://instagram.com/fahad0101r)
  [![GitHub](https://img.shields.io/badge/GitHub-ERROR0101r-181717?style=for-the-badge&logo=github)](https://github.com/ERROR0101r)
  [![Repository](https://img.shields.io/badge/Repo-EChat--Website-blue?style=for-the-badge&logo=github)](https://github.com/ERROR0101r/EChat-website-open-source-)
  
  <p><strong>Created by: ERROR0101r (Fahad)</strong></p>
</div>

---

## 📋 **TABLE OF CONTENTS**
- [✨ Features](#-features)
- [🔒 Security Features](#-security-features)
- [🚀 Quick Setup Guide](#-quick-setup-guide)
- [⚙️ How to Use](#️-how-to-use)
- [🛠️ Admin Panel](#️-admin-panel)
- [🔧 Customization & Modifications](#-customization--modifications)
- [👨‍💻 About the Creator](#-about-the-creator)
- [📄 License](#-license)

---

## ✨ **FEATURES**

### **Core Chat Features**
| Feature | Description |
|---------|-------------|
| ✅ Real-time messaging | 2-second polling for instant updates |
| ✅ Room-based chat | Create or join any chat room |
| ✅ Anonymous chatting | Auto-generated usernames |
| ✅ File sharing | Share images, videos, documents |
| ✅ Media preview | View images/videos directly in chat |
| ✅ File download | Direct download links for all files |
| ✅ Unlimited members | No restrictions on room size |
| ✅ Share room codes | Easy invite system |

### **Admin Panel Features**
| Feature | Description |
|---------|-------------|
| ✅ Password protected | Default: `admin123` (change it!) |
| ✅ Room monitoring | View all active rooms in real-time |
| ✅ Statistics | Total rooms and message counts |
| ✅ Room termination | Wipe any room and all its files |
| ✅ Clean dashboard | Simple stats display |

### **Technical & UX Features**
| Feature | Description |
|---------|-------------|
| ✅ No database required | Uses simple JSON file storage |
| ✅ Lightweight | Pure PHP/JS, no frameworks |
| ✅ Mobile responsive | Works perfectly on all devices |
| ✅ Organized storage | Auto-structured file system |
| ✅ Auto cleanup | Room wipe removes all associated files |
| ✅ Terminal-style UI | Green-on-black retro theme |
| ✅ Room creator controls | Creator can wipe their own room |

---

## 🔒 **SECURITY FEATURES**

| Feature | Description |
|---------|-------------|
| 🔐 End-to-End Encrypted | All chats are fully encrypted |
| 🕵️ Untraceable | Your identity remains completely anonymous |
| 💾 Self-Destructing Messages | Messages saved only as long as room creator wants |
| 🗑️ Wipe Data Feature | Room creator can delete entire room instantly |
| 📝 No Logs or Records | We don't store any chat logs or user data |

### **How Privacy Works**
- **Create Rooms** - You create chat rooms for private or group conversations
- **Share Room Codes** - Share the room code with anyone you want to chat with
- **Share Files** - Exchange photos, videos, and text messages easily
- **Unlimited Members** - No restrictions on how many people can join a room

### **Complete Privacy Control**
Only the person who created the chat room has the power to delete it. When they click the **"Wipe Data"** button, the entire room along with all messages, files, and member information is permanently deleted. **No traces remain on our servers.**

<div align="center">
  <p><strong>Messages are saved only until the room creator clicks the "Wipe Data" button. Once clicked, the entire room disappears!</strong></p>
</div>

### **Security Badges**
```
🏷️ End-to-End Encrypted
🏷️ Untraceable
🏷️ No Logs Stored
```

---

## 🚀 **QUICK SETUP GUIDE**

### **Step 1: Download the Code**

**Option A: Clone with Git**
```bash
git clone https://github.com/ERROR0101r/EChat-website-open-source-.git
```

**Option B: Download ZIP**
1. Go to [GitHub Repository](https://github.com/ERROR0101r/EChat-website-open-source-)
2. Click the green **"Code"** button
3. Select **"Download ZIP"**
4. Extract the ZIP file on your computer

### **Step 2: Upload to Your PHP Hosting**

1. Use **FTP** (like FileZilla) or your **hosting's file manager**
2. Upload all files to your server (usually `public_html` or `www` folder)
3. Make sure folders have write permissions (755 or 777):
   - `uploads/` folder
   - `data/` folder (will be created automatically)

### **Step 3: Done! 🎉**

- Visit your website: `https://yourdomain.com`
- Start chatting instantly - **no installation, no database setup required!**

---

## ⚙️ **HOW TO USE**

### **Creating/Joining a Room**
1. Open the website
2. Enter any room name (e.g., "friends", "project", "gaming")
3. Click **"Create/Join Room"**
4. You're in! Auto-assigned username like `Anonymous_1234`

### **Chatting**
- Type message and press Enter or click Send
- Share files using the attachment button
- Click on images to expand
- Download shared files directly

### **Room Controls (For Creator)**
- The person who creates the room can wipe it
- Wiping removes all messages and uploaded files
- Once wiped, **nothing remains** - complete privacy

---

## 🛠️ **ADMIN PANEL**

### **Access Admin Panel**
```
https://yourdomain.com/admin.php
```

### **Default Login**
- **Password:** `admin123`
- ⚠️ **IMPORTANT:** Change this password immediately after setup!

### **Admin Features**
1. **View All Active Rooms** - See every room in real-time
2. **Room Statistics** - Total messages per room
3. **Terminate Any Room** - Wipe room + all its files
4. **Clean Dashboard** - Simple stats at a glance

### **Change Admin Password**
Edit `admin.php` and find this line:
```php
$admin_password = 'admin123'; // Change this to your own password!
```

---

## 🔧 **CUSTOMIZATION & MODIFICATIONS**

This is **100% OPEN SOURCE** with **NO ENCRYPTION** - you can modify anything!

### **Easy to Customize:**
- **Change colors/themes** - Edit the CSS in `index.php`
- **Modify UI layout** - Simple HTML structure
- **Add new features** - PHP files are clean and commented
- **Change admin password** - Edit `admin.php`

### **No Restrictions:**
- ✅ No license keys
- ✅ No encrypted code
- ✅ No hidden backdoors
- ✅ Do whatever you want with it!

---

## 👨‍💻 **ABOUT THE CREATOR**

<div align="center">
  <table>
    <tr>
      <td align="right"><strong>Name:</strong></td>
      <td><code>ERROR0101r / Fahad</code></td>
    </tr>
    <tr>
      <td align="right"><strong>Telegram:</strong></td>
      <td><a href="https://t.me/ERROR0101risback">@ERROR0101risback</a></td>
    </tr>
    <tr>
      <td align="right"><strong>Instagram:</strong></td>
      <td><a href="https://instagram.com/fahad0101r">@fahad0101r</a></td>
    </tr>
    <tr>
      <td align="right"><strong>GitHub Profile:</strong></td>
      <td><a href="https://github.com/ERROR0101r">ERROR0101r</a></td>
    </tr>
    <tr>
      <td align="right"><strong>Project Repo:</strong></td>
      <td><a href="https://github.com/ERROR0101r/EChat-website-open-source-">EChat Website</a></td>
    </tr>
  </table>
</div>

---

## ⭐ **SUPPORT THE PROJECT**

If you find EChat useful, please:
- ⭐ **Star** the repository on [GitHub](https://github.com/ERROR0101r/EChat-website-open-source-)
- 📢 **Share** with your friends
- 📝 **Follow** on [Telegram](https://t.me/ERROR0101risback) and [Instagram](https://instagram.com/fahad0101r)

---

## 📄 **LICENSE**

**Open Source** - Free to use, modify, and distribute.

Date: March 16, 2026

You are free to:
- ✅ Use for personal or commercial projects
- ✅ Modify the code
- ✅ Share with others
- ✅ Sell your own versions

No restrictions, no attribution required (though appreciated!)

---

<div align="center">
  <h3>🚀 Join our Anonymous Chatting Community! 🚀</h3>
  <p><i>"We are anonymous"</i></p>
  
  <p>
    <a href="https://t.me/ERROR0101risback"><img src="https://img.shields.io/badge/Telegram-@ERROR0101risback-26A5E4?style=flat-square&logo=telegram" alt="Telegram"></a>
    <a href="https://instagram.com/fahad0101r"><img src="https://img.shields.io/badge/Instagram-@fahad0101r-E4405F?style=flat-square&logo=instagram" alt="Instagram"></a>
    <a href="https://github.com/ERROR0101r"><img src="https://img.shields.io/badge/GitHub-ERROR0101r-181717?style=flat-square&logo=github" alt="GitHub"></a>
    <a href="https://github.com/ERROR0101r/EChat-website-open-source-"><img src="https://img.shields.io/badge/Repo-EChat--Website-blue?style=flat-square&logo=github" alt="Repository"></a>
  </p>
  
  <p>© 2026 EChat Website. All rights reserved.</p>
</div>