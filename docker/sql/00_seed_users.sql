INSERT IGNORE INTO `users` (`nickname`, `password_hash`, `is_public`, `role`) VALUES
('filip', 'pbkdf2_sha256$210000$bXlTa3lMb2ctZmlsaXAtMjAyNi12MQ==$10dIsnXdKF9LSoszIf6HIn+MQpLreTQxsR2I0ei78+U=', 1, 'user'),
('peter', 'pbkdf2_sha256$210000$bXlTa3lMb2ctcGV0ZXItMjAyNi12MQ==$HUWyT8wuokasdA3CwOX2bFNYMcFph/KtMo+zflzqHKY=', 0, 'user'),
('admin', 'pbkdf2_sha256$210000$bXlTa3lMb2ctYWRtaW4tMjAyNi12MQ==$WGD2StZZWAUFhC132QRJtQj91n7TG6U3tctlSehB6v4=', 0, 'admin');
