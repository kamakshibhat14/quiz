const express = require('express');
const fs = require('fs');
const path = require('path');
const bodyParser = require('body-parser');

const app = express();
const PORT = 3000;

app.use(express.static(path.join(__dirname)));
app.use(bodyParser.json());

const USERS_FILE = 'users.json';

// Helper function to read users from file
function readUsersFromFile() {
    if (!fs.existsSync(USERS_FILE)) {
        return [];
    }
    const data = fs.readFileSync(USERS_FILE);
    return JSON.parse(data);
}

// Helper function to write users to file
function writeUsersToFile(users) {
    fs.writeFileSync(USERS_FILE, JSON.stringify(users, null, 2));
}

// Route for signup/login
app.post('/signup-login', (req, res) => {
    const { username, password } = req.body;

    const users = readUsersFromFile();

    // Check if user already exists
    const user = users.find(u => u.username === username);

    if (user) {
        // Login: Check if password matches
        if (user.password === password) {
            return res.json({ success: true, message: 'Login successful!' });
        } else {
            return res.json({ success: false, message: 'Incorrect password!' });
        }
    } else {
        // Signup: Add new user
        users.push({ username, password });
        writeUsersToFile(users);
        return res.json({ success: true, message: 'Signup successful!' });
    }
});

app.listen(PORT, () => {
    console.log(`Server is running on http://localhost:${PORT}`);
});
