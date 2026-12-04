use std::net::SocketAddr;

#[tokio::main]
async fn main() {
    if std::env::args().any(|arg| arg == "--healthcheck") {
        let response = tokio::net::TcpStream::connect("127.0.0.1:3000").await;
        std::process::exit(if response.is_ok() { 0 } else { 1 });
    }
    let address = SocketAddr::from(([0, 0, 0, 0], 3000));
    let listener = tokio::net::TcpListener::bind(address).await.expect("bind HTTP listener");
    println!("Rust processor listening on {address}");
    axum::serve(listener, processor::router()).await.expect("serve API");
}
