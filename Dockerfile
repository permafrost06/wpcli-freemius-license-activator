FROM wordpress:cli

RUN mkdir -p /home/www-data/.wp-cli/commands

# Add your command file into the container
COPY wpcli-freemius-license-activator.php /home/www-data/.wp-cli/commands/freemius-license-cli.php

# (Optional) Add global config so it’s always required
RUN echo "require:" >> /home/www-data/.wp-cli/config.yml \
    && echo "  - /home/www-data/.wp-cli/commands/freemius-license-cli.php" >> /home/www-data/.wp-cli/config.yml
