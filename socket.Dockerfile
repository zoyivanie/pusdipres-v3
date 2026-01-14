FROM node:18.16.0-alpine
WORKDIR /app
COPY . .
RUN npm install
EXPOSE 2000
CMD ["node", "index.js"]
