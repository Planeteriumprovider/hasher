$hash = '$2y$12$DMdgmuWAEpT405woFd0JmeoRRN8YNS14fHmYyBAh88WrZPp3kcK3K';

if (password_verify($password, $hash)) {
    echo "OK";
} else {
    echo "Falsch";
}
