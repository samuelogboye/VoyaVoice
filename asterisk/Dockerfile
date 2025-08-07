FROM debian:bullseye-slim

# Install dependencies
RUN apt-get update && apt-get install -y \
    asterisk \
    asterisk-modules \
    asterisk-config \
    asterisk-core-sounds-en \
    supervisor \
    && rm -rf /var/lib/apt/lists/*

# Create asterisk user
RUN useradd -r -s /bin/false asterisk \
    && chown -R asterisk:asterisk /var/lib/asterisk \
    && chown -R asterisk:asterisk /var/log/asterisk \
    && chown -R asterisk:asterisk /var/spool/asterisk

# Copy configuration files
COPY config/ /etc/asterisk/

# Copy supervisor configuration
COPY supervisor.conf /etc/supervisor/conf.d/asterisk.conf

# Set proper permissions
RUN chown -R asterisk:asterisk /etc/asterisk

# Expose ports
EXPOSE 5060/udp 5061 5038 10000-10099/udp

# Start supervisor
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/supervisord.conf"]