 CREATE TABLE Users (
    user_id INT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

 Create TABLE Tasks (
    task_id INT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE
);

--test data to ensure tables worked correctly, comment out after testing
-- INSERT INTO Users (user_id, username, password_hash, email) VALUES
(1, 'john_doe', '$2y$10$e0NR51Z5J', 'john.doe@example.com');

-- INSERT INTO Tasks (task_id, user_id, title, description) VALUES
(1, 1, 'Buy groceries', 'Milk, Bread, Eggs'),
(2, 1, 'Finish project', 'Complete the final report for the project');

SELECT * FROM Users;
SELECT * FROM Tasks;