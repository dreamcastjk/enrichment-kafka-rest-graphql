FROM node:20-alpine

WORKDIR /app

RUN npm install -g spectaql

ENTRYPOINT ["spectaql"]
CMD ["config.yml", "--target-dir", "public"]
