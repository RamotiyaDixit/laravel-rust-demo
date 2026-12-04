FROM rust:1-slim AS build
WORKDIR /app
COPY Cargo.toml ./
COPY src ./src
RUN cargo build --release

FROM debian:bookworm-slim
RUN useradd -r -u 10001 appuser
COPY --from=build /app/target/release/processor /usr/local/bin/processor
USER appuser
EXPOSE 3000
CMD ["/usr/local/bin/processor"]
