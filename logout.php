<?php
session_start();
session_destroy();
header("Location: login.php");
exit();
?>
```

---

## 📋 **Test Credentials**
```
Employee:
Email: employee@test.com
Password: 123456

Manager:
Email: manager@test.com
Password: 123456