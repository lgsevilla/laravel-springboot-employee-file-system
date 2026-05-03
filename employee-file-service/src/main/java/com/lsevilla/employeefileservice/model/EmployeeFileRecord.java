package com.lsevilla.employeefileservice.model;
import java.time.LocalDateTime;

public class EmployeeFileRecord {
    
    private Long id;
    private Long userId;
    private String eventType;
    private String title;
    private String description;
    private String status;
    private LocalDateTime createdAt;

    public EmployeeFileRecord(Long id, Long userId, String eventType, String title,
                            String description, String status, LocalDateTime createdAt) {
        this.id = id;
        this.userId = userId;
        this.eventType = eventType;
        this.title = title;
        this.description = description;
        this.status = status;
        this.createdAt = createdAt;
    }

    public Long getId() {return id;}
    public Long getUserId() {return userId;}
    public String getEventType() {return eventType;}
    public String getTitle() {return title;}
    public String getDescription() {return description;}
    public String getStatus() {return status;}
    public LocalDateTime getCreatedAt() {return createdAt;}

}
