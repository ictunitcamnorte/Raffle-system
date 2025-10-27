-- Linking table to associate participants with raffle events
CREATE TABLE IF NOT EXISTS participant_event (
    id INT AUTO_INCREMENT PRIMARY KEY,
    participant_id INT NOT NULL,
    raffle_event_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE,
    FOREIGN KEY (raffle_event_id) REFERENCES raffle_events(id) ON DELETE CASCADE,
    UNIQUE KEY unique_participant_event (participant_id, raffle_event_id)
);
