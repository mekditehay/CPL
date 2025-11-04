FROM python:3.11-slim

WORKDIR /app

# ስርዓት መገልገያዎችን መጫን
RUN apt-get update && apt-get install -y \
nginx \
&& rm -rf /var/lib/apt/lists/*

# Python dependencies መጫን
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# የአፕሊኬሽን ፋይሎችን መገልገያ
COPY . .

# የፍቃድ ማስተካከያ
RUN chmod 644 users.json && \
chmod 755 /app && \
chmod 644 /app/*.py

# nginx ማዋቀር
COPY nginx.conf /etc/nginx/sites-available/default
RUN ln -sf /dev/stdout /var/log/nginx/access.log && \
ln -sf /dev/stderr /var/log/nginx/error.log

# አስፈላጊ የፋይል መፍጠሪያ
RUN touch error.log && \
chmod 666 error.log && \
chmod 666 users.json

# የመግቢያ ነጥብ
CMD service nginx start && python bot.py